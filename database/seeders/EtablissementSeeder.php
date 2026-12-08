<?php

namespace Database\Seeders;

use App\Models\Etablissement;
use Illuminate\Database\Seeder;

class EtablissementSeeder extends Seeder
{
    public function run(): void
    {
        $liste = [
            ['Groupe scolaire Les Lauriers', 'Cocody', 'Primaire', 'partenaire', 'M. le Directeur'],
            ['Collège Moderne du Plateau', 'Plateau', 'Secondaire', 'partenaire', 'Mme la Proviseure'],
            ['Lycée Sainte-Marie', 'Cocody', 'Secondaire', 'partenaire', 'M. le Censeur'],
            ['École primaire Les Colibris', 'Bingerville', 'Primaire', 'en_discussion', 'Mme la Directrice'],
            ['Institut Supérieur Horizon', 'Marcory', 'Supérieur', 'prospect', null],
        ];
        foreach ($liste as [$nom, $commune, $niveau, $statut, $contact]) {
            Etablissement::firstOrCreate(['nom' => $nom], ['commune' => $commune, 'niveau' => $niveau, 'statut' => $statut, 'contact_nom' => $contact]);
        }
    }
}
