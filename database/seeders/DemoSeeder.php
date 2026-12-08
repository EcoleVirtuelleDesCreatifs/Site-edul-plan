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
    private array $moyens = ['orange_money', 'wave', 'mtn_momo', 'moov_money', 'carte'];

    public function run(): void
    {
        $mdp = config('eduplan.seed_password');
        // document d'exemple pour les dossiers de démonstration
        \Illuminate\Support\Facades\Storage::disk('local')->put('documents/demo/exemple.pdf', "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj 2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj 3 0 obj<</Type/Page/MediaBox[0 0 595 842]/Parent 2 0 R>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF");
        $annee = (now()->month >= 6 ? now()->year : now()->year - 1);
        $annee = $annee.'-'.($annee + 1);

        // ---- Famille principale (espace parent de la maquette)
        $koffi = $this->parent('M.', 'Koffi', 'KOUASSI', '0700000000', 'koffi.kouassi@exemple.com', 'Cocody', 'Comptable', $mdp);
        $koffi->update(['adresse' => 'Angré 8e tranche', 'numero_piece' => 'CI0012345678', 'revenus' => '300 000 – 600 000 F CFA']);
        $aya = $this->enfant($koffi, 'Aya', 'CM2', 'Groupe scolaire Les Lauriers', '2015-03-14', 'Fille', 0);
        $yao = $this->enfant($koffi, 'Yao', '5e', 'Collège Moderne du Plateau', '2013-09-02', 'Garçon', 1);
        $this->dossier($koffi, $aya, 300000, 4, 2, today()->subMonths(3)->day(5), $annee, 2);
        $this->dossier($koffi, $yao, 360000, 6, 1, today()->subMonths(2)->day(10), $annee, 2);

        // ---- Autres familles (back-office)
        $familles = [
            ['Mme', 'Mariam', 'TRAORÉ', 'Moussa', '3e', 'Lycée Sainte-Marie', 420000, 6, 'en_etude', 'Yopougon'],
            ['M.', 'Jean-Marc', 'YAO', 'Inès', 'CE2', 'École primaire Les Colibris', 180000, 4, 'incomplete', 'Cocody'],
            ['Mme', 'Fatou', 'DIALLO', 'Awa', '6e', 'Collège Moderne du Plateau', 330000, 5, 'en_etude', 'Plateau'],
            ['M.', 'Serge', 'KONAN', 'Eric', 'Terminale', 'Lycée Sainte-Marie', 480000, 8, 'validee', 'Marcory'],
            ['Mme', 'Aminata', 'COULIBALY', 'Salif', 'CM1', 'Groupe scolaire Les Lauriers', 260000, 4, 'validee', 'Abobo'],
            ['M.', 'Patrick', 'ASSI', 'Grâce', '4e', 'Collège Moderne du Plateau', 345000, 6, 'refusee', 'Koumassi'],
            ['Mme', 'Christelle', 'BROU', 'Noah', 'CP1', 'École primaire Les Colibris', 150000, 3, 'validee', 'Bingerville'],
            ['M.', 'Ibrahim', 'DOSSO', 'Hawa', '2nde', 'Lycée Sainte-Marie', 450000, 9, 'en_etude', 'Adjamé'],
            ['Mme', 'Rose', 'GNAHORÉ', 'Ange', 'CM2', 'Groupe scolaire Les Lauriers', 290000, 4, 'validee_retard', 'Yopougon'],
            ['M.', 'Hervé', 'KOFFI', 'Lucie', '1re', 'Lycée Sainte-Marie', 470000, 8, 'validee_retard', 'Treichville'],
            ['Mme', 'Nadia', 'BAMBA', 'Ismaël', 'CE1', 'École primaire Les Colibris', 175000, 4, 'validee', 'Port-Bouët'],
            ['M.', 'Didier', 'TANOH', 'Emma', '5e', 'Collège Moderne du Plateau', 340000, 6, 'validee', 'Cocody'],
        ];
        foreach ($familles as $i => [$civ, $prenom, $nom, $enfantPrenom, $classe, $etab, $montant, $n, $statut, $commune]) {
            $tel = '0'.[1, 5, 7][$i % 3].str_pad((string) (10000000 + $i * 1234567 % 89999999), 8, '0', STR_PAD_LEFT);
            $u = $this->parent($civ, $prenom, $nom, $tel, mb_strtolower(str_replace(['É', 'Ë', ' '], ['e', 'e', ''], $prenom.'.'.$nom)).'@exemple.com', $commune, 'Commerçant(e)', $mdp);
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
        $plan = Plan::where('reference', 'like', 'PL-%')->whereHas('user', fn ($q) => $q->where('nom', 'GNAHORÉ'))->first();
        if ($plan) {
            $e = $plan->echeances()->where('statut', '!=', 'payee')->first();
            Paiement::create(['reference' => Paiement::nouvelleReference(), 'user_id' => $plan->user_id, 'plan_id' => $plan->id, 'echeance_id' => $e->id,
                'montant' => $e->montant, 'moyen' => 'mtn_momo', 'telephone' => $plan->user->telephone, 'statut' => 'echoue',
                'message' => 'Solde insuffisant.', 'passerelle' => 'simulation', 'created_at' => now()->subHours(3)]);
        }

        MessageContact::create(['nom' => 'Directeur · Institut Horizon', 'telephone' => '0102030405', 'email' => 'direction@horizon.ci', 'profil' => 'Établissement scolaire', 'message' => 'Nous souhaitons proposer EDUPLAN à nos étudiants de BTS.']);
        MessageContact::create(['nom' => 'Brigitte ADOU', 'telephone' => '0708091011', 'profil' => 'Parent d’élève', 'message' => 'Puis-je faire une demande pour trois enfants dans deux écoles différentes ?']);

        Journal::noter('demo', 'Données de démonstration chargées', 'bi-stars text-vert');
        $this->command?->info("Démo : parent 07 00 00 00 00 / koffi.kouassi@exemple.com · mot de passe « $mdp » · PIN 1234");
    }

    private function parent(string $civ, string $prenom, string $nom, string $tel, string $email, string $commune, string $profession, string $mdp): User
    {
        return User::firstOrCreate(['email' => $email], [
            'role' => 'parent', 'civilite' => $civ, 'prenoms' => $prenom, 'nom' => $nom, 'telephone' => $tel, 'commune' => $commune,
            'adresse' => $commune, 'profession' => $profession, 'nationalite' => 'Ivoirienne', 'type_piece' => 'Carte nationale d’identité',
            'numero_piece' => 'CI00'.random_int(10000000, 99999999), 'expiration_piece' => now()->addYears(3), 'date_naissance' => now()->subYears(38),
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
                    'statut' => 'reussi', 'passerelle' => 'simulation', 'operateur_reference' => 'SIM'.random_int(100000, 999999),
                    'paye_le' => $ech->payee_le, 'created_at' => $ech->payee_le]);
                $p->attribuerRecu();
            }
        }
        foreach (['identite' => 'Carte nationale d’identité', 'domicile' => 'Justificatif de domicile', 'revenus' => 'Bulletin de salaire', 'inscription' => 'Certificat d’inscription · '.$e->prenoms] as $type => $lib) {
            $u->documents()->firstOrCreate(['type' => $type, 'enfant_id' => in_array($type, ['inscription'], true) ? $e->id : null], [
                'demande_id' => $d->id, 'libelle' => $lib, 'chemin' => 'documents/demo/exemple.pdf', 'nom_original' => 'exemple.pdf', 'mime' => 'application/pdf', 'taille' => 182000, 'statut' => 'valide',
            ]);
        }
    }
}
