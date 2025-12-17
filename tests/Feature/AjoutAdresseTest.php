<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AjoutAdresseTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_ajout_adresse(): void
    {
        $response = $this->get('/ajout-adresse');
        $response->assertStatus(200);
    }

    public function test_post_ajout_adresse_success(): void
    {
        $response = $this->post('/ajout-adresse', [
            'numero_rue' => '12',
            'nom_voie'   => 'Rue des Lilas',
            'code_postal'=> '75001',
            'commune'    => 'Paris',
        ]);

        // DÉBOGAGE - AJOUTEZ CES LIGNES
        echo "\n=== DÉBOGAGE ===\n";
        echo "Status: " . $response->status() . "\n";
        echo "Redirect: " . $response->headers->get('Location') . "\n";
        echo "Session complète:\n";
        print_r($response->getSession()->all());

        if ($response->getSession()->has('errors')) {
            echo "Erreurs de validation:\n";
            print_r($response->getSession()->get('errors')->all());
        }
        echo "=================\n\n";

        $response->assertStatus(302);
        $response->assertSessionHas('success', 'Adresse ajoutée avec succès !');
    }

    public function test_post_ajout_adresse_validation_errors(): void
    {
        $response = $this->post('/ajout-adresse', []);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['numero_rue', 'nom_voie', 'code_postal', 'commune']);
    }
}