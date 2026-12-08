<?php

namespace Database\Seeders;

use App\Models\Etablissement;
use Illuminate\Database\Seeder;

class EtablissementSeeder extends Seeder
{
    public function run(): void
    {
        $liste = [
            // établissements FICTIFS de démonstration : remplacez-les par vos partenaires réels
            ['Groupe scolaire Les Lauriers', 'Ouagadougou', 'Primaire', 'partenaire', 'M. le Directeur'],
            ['Collège Moderne de Ouaga 2000', 'Ouagadougou', 'Secondaire', 'partenaire', 'Mme la Proviseure'],
            ['Lycée Sainte-Marie', 'Ouagadougou', 'Secondaire', 'partenaire', 'M. le Censeur'],
            ['École primaire Les Colibris', 'Bobo-Dioulasso', 'Primaire', 'en_discussion', 'Mme la Directrice'],
            ['Institut Supérieur Horizon', 'Koudougou', 'Supérieur', 'prospect', null],
        ];
        foreach ($liste as [$nom, $commune, $niveau, $statut, $contact]) {
            Etablissement::firstOrCreate(['nom' => $nom], ['commune' => $commune, 'niveau' => $niveau, 'statut' => $statut, 'contact_nom' => $contact]);
        }
    }
}
