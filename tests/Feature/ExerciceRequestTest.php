<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ExerciceRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_exercice_request_validation()
    {
        // Envoi d’un POST vide pour provoquer des erreurs
        $response = $this->post(route('exercices.store'), []);

        // Laravel doit renvoyer des erreurs pour les champs obligatoires
        $response->assertSessionHasErrors([
            'nom_programme',
            'nom_athlete',
            'date_debut',
            'date_fin',
            'type_exercice',
            'objectifs',
        ]);
    }
}
