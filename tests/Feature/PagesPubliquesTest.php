<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesPubliquesTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_pages_publiques_repondent(): void
    {
        foreach (['/', '/qui-sommes-nous', '/processus', '/eligibilite', '/faire-une-demande', '/inscription', '/connexion', '/sitemap.xml', '/robots.txt'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_l_espace_parent_demande_une_connexion(): void
    {
        $this->get('/espace')->assertRedirect('/connexion');
        $this->get('/admin')->assertRedirect('/admin/connexion');
    }

    public function test_le_formulaire_de_contact_enregistre_le_message(): void
    {
        $this->postJson('/contact', ['nom' => 'Awa', 'telephone' => '07 01 02 03 04', 'profil' => 'Parent d’élève'])->assertOk();
        $this->assertDatabaseHas('messages_contact', ['nom' => 'Awa', 'telephone' => '0701020304']);
    }
}
