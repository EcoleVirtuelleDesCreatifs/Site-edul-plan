<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class EquipeSeeder extends Seeder
{
    public function run(): void
    {
        $mdp = config('eduplan.seed_password');
        $equipe = [
            ['Aïcha', 'OUÉDRAOGO', 'admin@educplan.net', 'admin', 'actif'],
            ['Moussa', 'KABORÉ', 'analyste@educplan.net', 'analyste', 'actif'],
            ['Salimata', 'SAWADOGO', 'conseil@educplan.net', 'conseiller', 'actif'],
            ['Boukary', 'ZONGO', 'recouvrement@educplan.net', 'recouvrement', 'actif'],
            ['Rasmata', 'COMPAORÉ', 'finance@educplan.net', 'lecture', 'invite'],
        ];
        foreach ($equipe as [$prenoms, $nom, $email, $role, $statut]) {
            User::firstOrCreate(['email' => $email], [
                'prenoms' => $prenoms, 'nom' => $nom, 'role' => $role, 'statut' => $statut,
                'password' => $mdp, 'email_verified_at' => now(),
            ]);
        }
        $this->command?->info("Équipe créée. Connexion : /admin/connexion · admin@educplan.net · mot de passe « $mdp » (à changer).");
    }
}
