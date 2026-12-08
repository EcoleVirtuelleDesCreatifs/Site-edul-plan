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
            ['Adjoua', 'N’GUESSAN', 'adjoua@eduplan.com', 'admin', 'actif'],
            ['Kevin', 'AKA', 'kevin@eduplan.com', 'analyste', 'actif'],
            ['Sarah', 'ZADI', 'sarah@eduplan.com', 'conseiller', 'actif'],
            ['Paul', 'DIBY', 'paul@eduplan.com', 'recouvrement', 'actif'],
            ['Lina', 'KOUAMÉ', 'lina@eduplan.com', 'lecture', 'invite'],
        ];
        foreach ($equipe as [$prenoms, $nom, $email, $role, $statut]) {
            User::firstOrCreate(['email' => $email], [
                'prenoms' => $prenoms, 'nom' => $nom, 'role' => $role, 'statut' => $statut,
                'password' => $mdp, 'email_verified_at' => now(),
            ]);
        }
        $this->command?->info("Équipe créée. Connexion : /admin/connexion · adjoua@eduplan.com · mot de passe « $mdp » (à changer).");
    }
}
