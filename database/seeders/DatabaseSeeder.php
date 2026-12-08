<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * php artisan migrate --seed          => établissements + équipe (+ démo en local)
     * php artisan db:seed --class=DemoSeeder => données fictives de démonstration
     */
    public function run(): void
    {
        $this->call([EtablissementSeeder::class, EquipeSeeder::class]);

        if (app()->environment('local')) {
            $this->call(DemoSeeder::class);
        }
    }
}
