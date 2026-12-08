<?php

namespace App\Services;

use App\Models\Echeance;
use App\Models\Journal;
use App\Models\Paiement;
use App\Models\User;
use App\Notifications\Admin\PaiementAVerifier;
use App\Notifications\Admin\PaiementEchoueAdmin;
use App\Notifications\PaiementDeclare;
use App\Notifications\PaiementEchoue;
use App\Notifications\PaiementRecu;
use App\Services\Payment\PaymentGateway;
use App\Services\Payment\ResultatPaiement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class PaiementService
{
    public function __construct(private PaymentGateway $passerelle) {}

    /** Crée la transaction et la lance auprès de l'opérateur. */
    public function lancer(Echeance $echeance, User $user, string $moyen, ?string $telephone, ?string $referenceTransaction = null): array
    {
        $plan = $echeance->plan;

        // une transaction déjà en cours pour cette échéance est réutilisée (double clic, rafraîchissement)
        $enCours = Paiement::where('echeance_id', $echeance->id)->where('statut', 'en_attente')
            ->when($this->passerelle->nom() !== 'transfert', fn ($q) => $q->where('created_at', '>', now()->subMinutes(15)))->first();
        if ($enCours) {
            return ['paiement' => $enCours, 'resultat' => new ResultatPaiement(ResultatPaiement::ATTENTE)];
        }

        $paiement = Paiement::create([
            'reference' => Paiement::nouvelleReference(),
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'echeance_id' => $echeance->id,
            'montant' => $echeance->montant,
            'moyen' => $moyen,
            'telephone' => $telephone ? telephone_local($telephone) : $user->telephone,
            'statut' => 'en_attente',
            'passerelle' => $this->passerelle->nom(),
            'operateur_reference' => $referenceTransaction ? mb_strtoupper(trim($referenceTransaction)) : null,
        ]);

        // paiement par transfert : l'équipe est prévenue pour vérifier la transaction
        if ($this->passerelle->nom() === 'transfert') {
            $paiement->load('user', 'plan.enfant', 'echeance');
            Journal::noter('paiement.declare', 'Paiement déclaré · '.$user->nom_complet.' · '.fcfa($paiement->montant).' · '.$paiement->moyen_libelle.' réf. '.$paiement->operateur_reference, 'bi-hourglass-split text-bleu', $paiement);
            $user->notify(new PaiementDeclare($paiement));
            Notification::send(User::equipe()->where('statut', 'actif')->get()->filter->peut('paiements.gerer'), new PaiementAVerifier($paiement));
        }

        $resultat = $this->passerelle->initier($paiement->load('user', 'plan', 'echeance'));
        if ($resultat->statut === ResultatPaiement::ECHOUE) {
            $this->echouer($paiement, $resultat->message);
        } elseif ($resultat->statut === ResultatPaiement::REUSSI) {
            $this->confirmer($paiement, $resultat->operateurReference);
        }

        return ['paiement' => $paiement->fresh(), 'resultat' => $resultat];
    }

    /** Interroge l'opérateur et applique le résultat. */
    public function actualiser(Paiement $paiement): Paiement
    {
        if ($paiement->statut !== 'en_attente') {
            return $paiement;
        }
        $r = $this->passerelle->verifier($paiement);
        if ($r->statut === ResultatPaiement::REUSSI) {
            $this->confirmer($paiement, $r->operateurReference, $r->donnees);
        } elseif ($r->statut === ResultatPaiement::ECHOUE) {
            $this->echouer($paiement, $r->message, $r->donnees);
        }

        return $paiement->fresh();
    }

    /** Paiement confirmé : échéance réglée, reçu émis, famille notifiée (idempotent). */
    public function confirmer(Paiement $paiement, ?string $operateurReference = null, array $donnees = []): Paiement
    {
        $confirme = DB::transaction(function () use ($paiement, $operateurReference, $donnees) {
            $p = Paiement::whereKey($paiement->id)->lockForUpdate()->first();
            if ($p->statut === 'reussi') {
                return false;
            }
            $p->update([
                'statut' => 'reussi',
                'paye_le' => now(),
                'operateur_reference' => $operateurReference ?? $p->operateur_reference,
                'donnees' => $donnees ?: $p->donnees,
            ]);
            $p->echeance->update(['statut' => 'payee', 'payee_le' => now()]);
            $p->attribuerRecu();
            $p->plan->actualiserStatut();

            return true;
        });

        $paiement = $paiement->fresh(['user', 'plan.enfant', 'plan.echeances', 'echeance']);
        if ($confirme) {
            Journal::noter('paiement.reussi', 'Paiement reçu · '.$paiement->user->nom_complet.' · '.fcfa($paiement->montant), 'bi-cash-coin text-vert', $paiement);
            $paiement->user->notify(new PaiementRecu($paiement));
        }

        return $paiement;
    }

    public function echouer(Paiement $paiement, ?string $message = null, array $donnees = [], bool $alerterEquipe = true): void
    {
        if ($paiement->statut !== 'en_attente') {
            return;
        }
        $paiement->update(['statut' => 'echoue', 'message' => $message, 'donnees' => $donnees ?: $paiement->donnees]);
        $paiement->load('user', 'plan.enfant', 'echeance');
        Journal::noter('paiement.echoue', 'Paiement échoué · '.$paiement->user->nom_complet.' · '.$paiement->moyen_libelle, 'bi-x-circle text-danger', $paiement);
        $paiement->user->notify(new PaiementEchoue($paiement));
        if ($alerterEquipe) {
            Notification::send(User::equipe()->where('statut', 'actif')->get()->filter->peut('paiements.voir'), new PaiementEchoueAdmin($paiement));
        }
    }

    /** Paiement enregistré par l'équipe (virement, espèces au guichet…). */
    public function enregistrerManuel(Echeance $echeance, User $agent, string $moyen, ?string $referenceExterne): Paiement
    {
        $plan = $echeance->plan;
        $paiement = Paiement::create([
            'reference' => Paiement::nouvelleReference(),
            'user_id' => $plan->user_id,
            'plan_id' => $plan->id,
            'echeance_id' => $echeance->id,
            'montant' => $echeance->montant,
            'moyen' => $moyen,
            'statut' => 'en_attente',
            'passerelle' => 'manuel',
            'operateur_reference' => $referenceExterne,
            'enregistre_par' => $agent->id,
        ]);

        return $this->confirmer($paiement, $referenceExterne);
    }
}
