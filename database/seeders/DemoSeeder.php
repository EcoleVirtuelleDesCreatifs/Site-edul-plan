<?php

namespace Database\Seeders;

use App\Models\Demande;
use App\Models\Echeance;
use App\Models\Enfant;
use App\Models\Etablissement;
use App\Models\Journal;
use App\Models\MessageContact;
use App\Models\Paiement;
use App\Models\Plan;
use App\Models\User;
use App\Services\Echeancier;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/** Données FICTIVES de démonstration, reprises de la maquette (dates recalculées à partir d'aujourd'hui). */
class DemoSeeder extends Seeder
{
    private array $moyens = ['orange_money', 'moov_money'];

    public function run(): void
    {
        $mdp = config('eduplan.seed_password');
        // document d'exemple pour les dossiers de démonstration
        \Illuminate\Support\Facades\Storage::disk('local')->put('documents/demo/exemple.pdf', "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj 2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj 3 0 obj<</Type/Page/MediaBox[0 0 595 842]/Parent 2 0 R>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF");
        $annee = (now()->month >= 6 ? now()->year : now()->year - 1);
        $annee = $annee.'-'.($annee + 1);

        // ---- Famille principale (espace parent de la maquette)
        $koffi = $this->parent('M.', 'Issouf', 'OUÉDRAOGO', '70123456', 'issouf.ouedraogo@exemple.com', 'Ouagadougou', 'Comptable', $mdp);
        $koffi->update(['adresse' => 'Ouaga 2000, secteur 15', 'numero_piece' => 'B12345678', 'revenus' => '300 000 – 600 000 F CFA']);
        $aya = $this->enfant($koffi, 'Aya', 'CM2', 'Groupe scolaire Les Lauriers', '2015-03-14', 'Fille', 0);
        $yao = $this->enfant($koffi, 'Yao', '5e', 'Collège Moderne de Ouaga 2000', '2013-09-02', 'Garçon', 1);
        $this->dossier($koffi, $aya, 300000, 4, 2, today()->subMonths(3)->day(5), $annee, 2);
        $this->dossier($koffi, $yao, 360000, 6, 1, today()->subMonths(2)->day(10), $annee, 2);

        // ---- Autres familles (back-office)
        $familles = [
            ['Mme', 'Mariam', 'TRAORÉ', 'Moussa', '3e', 'Lycée Sainte-Marie', 420000, 6, 'en_etude', 'Ouagadougou'],
            ['M.', 'Jean-Marc', 'SANOU', 'Inès', 'CE2', 'École primaire Les Colibris', 180000, 4, 'incomplete', 'Bobo-Dioulasso'],
            ['Mme', 'Fatou', 'DIALLO', 'Awa', '6e', 'Collège Moderne de Ouaga 2000', 330000, 5, 'en_etude', 'Ouagadougou'],
            ['M.', 'Serge', 'YAMÉOGO', 'Eric', 'Terminale', 'Lycée Sainte-Marie', 480000, 8, 'validee', 'Ouagadougou'],
            ['Mme', 'Aminata', 'COULIBALY', 'Salif', 'CM1', 'Groupe scolaire Les Lauriers', 260000, 4, 'validee', 'Saaba'],
            ['M.', 'Patrick', 'ILBOUDO', 'Grâce', '4e', 'Collège Moderne de Ouaga 2000', 345000, 6, 'refusee', 'Ouagadougou'],
            ['Mme', 'Christelle', 'SOMÉ', 'Noah', 'CP1', 'École primaire Les Colibris', 150000, 3, 'validee', 'Bobo-Dioulasso'],
            ['M.', 'Ibrahim', 'OUATTARA', 'Hawa', '2nde', 'Lycée Sainte-Marie', 450000, 9, 'en_etude', 'Ouagadougou'],
            ['Mme', 'Rose', 'NIKIÉMA', 'Ange', 'CM2', 'Groupe scolaire Les Lauriers', 290000, 4, 'validee_retard', 'Ouagadougou'],
            ['M.', 'Hervé', 'TAPSOBA', 'Lucie', '1re', 'Lycée Sainte-Marie', 470000, 8, 'validee_retard', 'Komsilga'],
            ['Mme', 'Nadia', 'ZOUNGRANA', 'Ismaël', 'CE1', 'École primaire Les Colibris', 175000, 4, 'validee', 'Bobo-Dioulasso'],
            ['M.', 'Didier', 'KABRÉ', 'Emma', '5e', 'Collège Moderne de Ouaga 2000', 340000, 6, 'validee', 'Ouagadougou'],
        ];
        foreach ($familles as $i => [$civ, $prenom, $nom, $enfantPrenom, $classe, $etab, $montant, $n, $statut, $commune]) {
            $tel = ['5', '6', '7'][$i % 3].str_pad((string) (1000000 + $i * 123457 % 8999999), 7, '0', STR_PAD_LEFT);
            $u = $this->parent($civ, $prenom, $nom, $tel, mb_strtolower(str_replace(['É', 'Ë', 'Ï', 'é', ' '], ['e', 'e', 'i', 'e', ''], $prenom.'.'.$nom)).'@exemple.com', $commune, 'Commerçant(e)', $mdp);
            $e = $this->enfant($u, $enfantPrenom, $classe, $etab, now()->subYears(8 + $i % 9)->format('Y-m-d'), $i % 2 ? 'Garçon' : 'Fille', $i);

            if (str_starts_with($statut, 'validee')) {
                $retard = $statut === 'validee_retard';
                $debut = $retard ? today()->subMonths(2)->subDays(4 + $i) : today()->subMonths(1)->subDays($i);
                $this->dossier($u, $e, $montant, $n, 1, $debut, $annee, $retard ? 1 : 2);
            } else {
                $d = $this->demande($u, $e, $montant, $n, 1, today()->addDays(15), $annee, $statut);
                $d->update(['created_at' => now()->subDays($i % 6)]);
                if ($statut === 'incomplete') {
                    $d->update(['message_famille' => 'Merci d’ajouter un justificatif de revenus récent (bulletin de salaire ou relevé mobile money).']);
                }
                if ($statut === 'refusee') {
                    $d->update(['message_famille' => 'Revenus déclarés insuffisants au regard du montant demandé.', 'traite_le' => now()->subDays(3)]);
                }
            }
        }

        // ---- Un paiement échoué et un en attente pour le suivi
        $plan = Plan::where('reference', 'like', 'PL-%')->whereHas('user', fn ($q) => $q->where('nom', 'NIKIÉMA'))->first();
        if ($plan) {
            $e = $plan->echeances()->where('statut', '!=', 'payee')->first();
            Paiement::create(['reference' => Paiement::nouvelleReference(), 'user_id' => $plan->user_id, 'plan_id' => $plan->id, 'echeance_id' => $e->id,
                'montant' => $e->montant, 'moyen' => 'moov_money', 'telephone' => $plan->user->telephone, 'statut' => 'echoue',
                'message' => 'Transaction introuvable sur notre compte marchand.', 'passerelle' => 'transfert', 'operateur_reference' => 'MP241201.0912.B45127', 'created_at' => now()->subHours(3)]);
        }

        $planYao = Plan::whereHas('enfant', fn ($q) => $q->where('prenoms', 'Yao'))->first();
        if ($planYao && ($e = $planYao->echeances()->where('statut', '!=', 'payee')->orderBy('numero')->first())) {
            Paiement::create(['reference' => Paiement::nouvelleReference(), 'user_id' => $planYao->user_id, 'plan_id' => $planYao->id, 'echeance_id' => $e->id,
                'montant' => $e->montant, 'moyen' => 'orange_money', 'telephone' => $planYao->user->telephone, 'statut' => 'en_attente',
                'passerelle' => 'transfert', 'operateur_reference' => 'PP'.now()->format('ymd').'.0815.A77412', 'created_at' => now()->subHours(2)]);
        }

        MessageContact::create(['nom' => 'Directeur · Institut Horizon', 'telephone' => '25301122', 'email' => 'direction@horizon.bf', 'profil' => 'Établissement scolaire', 'message' => 'Nous souhaitons proposer EDUPLAN à nos étudiants de BTS.']);
        MessageContact::create(['nom' => 'Brigitte KAMBOU', 'telephone' => '76543210', 'profil' => 'Parent d’élève', 'message' => 'Puis-je faire une demande pour trois enfants dans deux écoles différentes ?']);

        Journal::noter('demo', 'Données de démonstration chargées', 'bi-stars text-vert');
        $this->command?->info("Démo : parent 70 12 34 56 / issouf.ouedraogo@exemple.com · mot de passe « $mdp » · PIN 1234");
    }

    private function parent(string $civ, string $prenom, string $nom, string $tel, string $email, string $commune, string $profession, string $mdp): User
    {
        return User::firstOrCreate(['email' => $email], [
            'role' => 'parent', 'civilite' => $civ, 'prenoms' => $prenom, 'nom' => $nom, 'telephone' => $tel, 'commune' => $commune,
            'adresse' => $commune, 'profession' => $profession, 'nationalite' => 'Burkinabè', 'type_piece' => 'CNIB (carte nationale d’identité burkinabè)',
            'numero_piece' => 'B'.random_int(10000000, 99999999), 'expiration_piece' => now()->addYears(3), 'date_naissance' => now()->subYears(38),
            'revenus' => '150 000 – 300 000 F CFA', 'pin' => Hash::make('1234'), 'password' => $mdp,
            'telephone_verified_at' => now(), 'email_verified_at' => now(), 'notif_sms' => true, 'notif_email' => true,
        ]);
    }

    private function enfant(User $u, string $prenom, string $classe, string $etab, string $naiss, string $sexe, int $rang): Enfant
    {
        $e = Etablissement::where('nom', $etab)->first();

        return $u->enfants()->firstOrCreate(['prenoms' => $prenom], [
            'nom' => $u->nom, 'classe' => $classe, 'date_naissance' => $naiss, 'sexe' => $sexe, 'lien' => $u->civilite === 'Mme' ? 'Mère' : 'Père',
            'etablissement_id' => $e?->id, 'etablissement_nom' => $etab, 'couleur' => Enfant::couleurPour($rang),
        ]);
    }

    private function demande(User $u, Enfant $e, int $montant, int $n, int $pas, Carbon $debut, string $annee, string $statut): Demande
    {
        return Demande::create([
            'reference' => Demande::nouvelleReference(), 'user_id' => $u->id, 'enfant_id' => $e->id, 'etablissement_id' => $e->etablissement_id,
            'etablissement_nom' => $e->etablissement_nom, 'etablissement_commune' => $e->etablissement?->commune ?? $u->commune, 'annee_scolaire' => $annee,
            'classe' => $e->classe, 'lien' => $e->lien, 'frais_scolarite' => $montant, 'frais_annexes' => 0, 'montant_total' => $montant,
            'nb_versements' => $n, 'frequence' => $pas, 'date_premier_versement' => $debut, 'moyen_prefere' => 'orange_money', 'statut' => $statut,
        ]);
    }

    /** Demande validée + plan + échéances, dont les $payees premières réglées. */
    private function dossier(User $u, Enfant $e, int $montant, int $n, int $pas, Carbon $debut, string $annee, int $payees): void
    {
        $d = $this->demande($u, $e, $montant, $n, $pas, $debut, $annee, 'validee');
        $d->update(['created_at' => $debut->copy()->subDays(20), 'traite_le' => $debut->copy()->subDays(15)]);
        $plan = Plan::create(['reference' => 'PL-'.$d->numero(), 'demande_id' => $d->id, 'user_id' => $u->id, 'enfant_id' => $e->id, 'annee_scolaire' => $annee,
            'montant_scolarite' => $montant, 'frais_service' => 0, 'montant_total' => $montant, 'nb_echeances' => $n, 'statut' => 'actif',
            'created_at' => $debut->copy()->subDays(15)]);
        foreach (Echeancier::calculer($montant, $n, $debut, $pas) as $i => $l) {
            $payee = $i < $payees && $l['date']->lte(today());
            $ech = Echeance::create(['plan_id' => $plan->id, 'numero' => $l['numero'], 'date_echeance' => $l['date'], 'montant' => $l['montant'],
                'statut' => $payee ? 'payee' : ($l['date']->lt(today()) ? 'en_retard' : 'a_venir'), 'payee_le' => $payee ? $l['date']->copy()->subDay()->setTime(9, 14) : null]);
            if ($payee) {
                $p = Paiement::create(['reference' => Paiement::nouvelleReference(), 'user_id' => $u->id, 'plan_id' => $plan->id, 'echeance_id' => $ech->id,
                    'montant' => $l['montant'], 'moyen' => $this->moyens[($u->id + $i) % count($this->moyens)], 'telephone' => $u->telephone,
                    'statut' => 'reussi', 'passerelle' => 'transfert', 'operateur_reference' => 'PP'.$ech->payee_le->format('ymd').'.'.random_int(1000, 9999).'.A'.random_int(10000, 99999),
                    'paye_le' => $ech->payee_le, 'created_at' => $ech->payee_le]);
                $p->attribuerRecu();
            }
        }
        foreach (['identite' => 'CNIB', 'domicile' => 'Justificatif de domicile', 'revenus' => 'Bulletin de salaire', 'inscription' => 'Certificat d’inscription · '.$e->prenoms] as $type => $lib) {
            $u->documents()->firstOrCreate(['type' => $type, 'enfant_id' => in_array($type, ['inscription'], true) ? $e->id : null], [
                'demande_id' => $d->id, 'libelle' => $lib, 'chemin' => 'documents/demo/exemple.pdf', 'nom_original' => 'exemple.pdf', 'mime' => 'application/pdf', 'taille' => 182000, 'statut' => 'valide',
            ]);
        }
    }
}
