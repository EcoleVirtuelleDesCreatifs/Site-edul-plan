<?php

namespace App\Services;

use App\Models\Demande;
use App\Models\Document;
use App\Models\Echeance;
use App\Models\Enfant;
use App\Models\Etablissement;
use App\Models\Journal;
use App\Models\Plan;
use App\Models\User;
use App\Notifications\Admin\NouvelleDemandeAdmin;
use App\Notifications\DemandeRecue;
use App\Notifications\DemandeRefusee;
use App\Notifications\DemandeValidee;
use App\Notifications\PieceManquante;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class DemandeService
{
    /** Enregistre une demande complète (enfant, établissement, plan souhaité, justificatifs). */
    public function creer(User $user, array $d, array $fichiers): Demande
    {
        $demande = DB::transaction(function () use ($user, $d, $fichiers) {
            $etab = Etablissement::trouver($d['etablissement']);
            $nomEtab = $etab?->nom ?? trim(preg_replace('/\s*\(partenaire\)\s*$/iu', '', $d['etablissement']));

            // enfant existant ou nouvel enfant
            $enfant = ! empty($d['enfant_id']) ? $user->enfants()->findOrFail($d['enfant_id']) : null;
            $infosEnfant = [
                'nom' => mb_strtoupper($d['enfant_nom']),
                'prenoms' => $d['enfant_prenoms'],
                'date_naissance' => $d['enfant_naissance'],
                'sexe' => $d['enfant_sexe'],
                'classe' => $d['classe'],
                'lien' => $d['lien'] ?? null,
                'matricule' => $d['matricule'] ?? null,
                'etablissement_id' => $etab?->id,
                'etablissement_nom' => $nomEtab,
            ];
            if ($enfant) {
                $enfant->update($infosEnfant);
            } else {
                $enfant = $user->enfants()->create($infosEnfant + ['couleur' => Enfant::couleurPour($user->enfants()->count())]);
            }

            $frais = montant_saisi($d['frais_scolarite']);
            $annexes = montant_saisi($d['frais_annexes'] ?? 0);
            $demande = Demande::create([
                'reference' => Demande::nouvelleReference(),
                'user_id' => $user->id,
                'enfant_id' => $enfant->id,
                'etablissement_id' => $etab?->id,
                'etablissement_nom' => $nomEtab,
                'etablissement_commune' => $d['etablissement_commune'],
                'annee_scolaire' => $d['annee_scolaire'],
                'classe' => $d['classe'],
                'lien' => $d['lien'] ?? null,
                'frais_scolarite' => $frais,
                'frais_annexes' => $annexes,
                'montant_total' => $frais + $annexes,
                'nb_versements' => (int) $d['nb_versements'],
                'frequence' => (int) $d['frequence'],
                'date_premier_versement' => $d['date_premier_versement'],
                'moyen_prefere' => $d['moyen_prefere'] ?? null,
                'statut' => 'en_etude',
            ]);

            foreach ($fichiers as $type => $fichier) {
                if ($fichier instanceof UploadedFile) {
                    $this->stockerDocument($user, $fichier, $type, $demande, $enfant);
                }
            }

            return $demande;
        });

        $demande->load('user', 'enfant');
        Journal::noter('demande.creee', 'Nouvelle demande '.$demande->reference.' · '.$user->nom_complet, 'bi-inboxes text-bleu', $demande);
        $user->notify(new DemandeRecue($demande));
        Notification::send($this->equipe('demandes.voir'), new NouvelleDemandeAdmin($demande));

        // option : validation automatique des demandes des établissements partenaires
        if (parametre('validation_auto_partenaires') && $demande->etablissement?->estPartenaire()) {
            $this->valider($demande, null, []);
        }

        return $demande;
    }

    public function stockerDocument(User $user, UploadedFile $fichier, string $type, ?Demande $demande = null, ?Enfant $enfant = null, ?string $libelle = null): Document
    {
        $chemin = $fichier->store('documents/'.$user->id, 'local');
        $libelleType = config("eduplan.documents_demande.$type.libelle") ?? config("eduplan.documents_types.$type", 'Document');
        if (! $libelle) {
            $libelle = $libelleType.($enfant && in_array($type, ['inscription', 'naissance'], true) ? ' · '.$enfant->prenoms : '');
        }

        return Document::create([
            'user_id' => $user->id,
            'demande_id' => $demande?->id,
            'enfant_id' => $enfant?->id,
            'type' => $type,
            'libelle' => $libelle,
            'chemin' => $chemin,
            'nom_original' => mb_substr($fichier->getClientOriginalName(), 0, 190),
            'mime' => $fichier->getMimeType(),
            'taille' => $fichier->getSize(),
            'statut' => 'en_attente',
        ]);
    }

    /** Valide la demande : crée le plan et ses échéances, puis prévient la famille. */
    public function valider(Demande $demande, ?User $agent, array $ajustements, ?string $message = null): Plan
    {
        $plan = DB::transaction(function () use ($demande, $agent, $ajustements, $message) {
            $n = (int) ($ajustements['nb_versements'] ?? $demande->nb_versements);
            $pas = (int) ($ajustements['frequence'] ?? $demande->frequence);
            $debut = Carbon::parse($ajustements['date_premier_versement'] ?? $demande->date_premier_versement);
            if ($debut->lt(today())) {
                $debut = today()->addDays(7);
            }
            $frais = Echeancier::fraisService($demande->montant_total);
            $lignes = Echeancier::calculer($demande->montant_total, $n, $debut, $pas, $frais);

            $plan = Plan::create([
                'reference' => 'PL-'.$demande->numero(),
                'demande_id' => $demande->id,
                'user_id' => $demande->user_id,
                'enfant_id' => $demande->enfant_id,
                'annee_scolaire' => $demande->annee_scolaire,
                'montant_scolarite' => $demande->montant_total,
                'frais_service' => $frais,
                'montant_total' => $demande->montant_total + $frais,
                'nb_echeances' => $n,
                'statut' => 'actif',
            ]);
            foreach ($lignes as $l) {
                Echeance::create(['plan_id' => $plan->id, 'numero' => $l['numero'], 'date_echeance' => $l['date'], 'montant' => $l['montant']]);
            }
            $demande->update([
                'statut' => 'validee',
                'nb_versements' => $n,
                'frequence' => $pas,
                'date_premier_versement' => $debut,
                'message_famille' => $message,
                'traite_par' => $agent?->id,
                'traite_le' => now(),
            ]);
            $demande->documents()->where('statut', 'en_attente')->update(['statut' => 'valide']);

            return $plan;
        });

        $plan->load('echeances', 'enfant', 'user');
        Journal::noter('demande.validee', ($agent ? $agent->nom_complet.' a validé' : 'Validation automatique de').' la demande '.$demande->reference, 'bi-check-circle text-vert', $demande);
        $demande->user->notify(new DemandeValidee($demande, $plan));

        return $plan;
    }

    public function refuser(Demande $demande, User $agent, string $motif): void
    {
        $demande->update(['statut' => 'refusee', 'message_famille' => $motif, 'traite_par' => $agent->id, 'traite_le' => now()]);
        Journal::noter('demande.refusee', $agent->nom_complet.' a refusé la demande '.$demande->reference, 'bi-x-circle text-danger', $demande);
        $demande->user->notify(new DemandeRefusee($demande));
    }

    public function demanderPiece(Demande $demande, User $agent, string $message): void
    {
        $demande->update(['statut' => 'incomplete', 'message_famille' => $message, 'traite_par' => $agent->id, 'traite_le' => now()]);
        Journal::noter('demande.incomplete', $agent->nom_complet.' a demandé une pièce pour '.$demande->reference, 'bi-chat-left-text text-bleu', $demande);
        $demande->user->notify(new PieceManquante($demande));
    }

    /** Une famille complète un dossier incomplet : il repasse en étude. */
    public function completer(Demande $demande): void
    {
        if ($demande->statut === 'incomplete') {
            $demande->update(['statut' => 'en_etude']);
            Journal::noter('demande.completee', 'Dossier complété par la famille · '.$demande->reference, 'bi-folder-check text-bleu', $demande);
            Notification::send($this->equipe('demandes.voir'), new NouvelleDemandeAdmin($demande, true));
        }
    }

    private function equipe(string $permission)
    {
        return User::equipe()->where('statut', 'actif')->get()->filter->peut($permission);
    }
}
