<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProgrammeRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_programme_request_validation()
    {
        // On envoie un POST vide pour déclencher les erreurs de validation
        $response = $this->post(route('programmes.store'), []);

        // On s'assure que la validation renvoie les erreurs pour chaque champ
        $response->assertSessionHasErrors(['titre', 'date_debut', 'date_fin']);
    }
}
