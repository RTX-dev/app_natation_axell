<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Programme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_form_user_programme_affiche_la_vue_avec_les_programmes()
    {
        // Arrange : crée quelques programmes
        $user = User::factory()->create();
        $programmes = Programme::factory()->count(3)->create();

        // Act : appelle la route
        $response = $this->actingAs($user)->get('/utilisateur-programme');

        // Assert : la vue et les données sont correctes
        $response->assertStatus(200);
        $response->assertViewIs('user-programme');
        $response->assertViewHas('programmes', function ($passed) use ($programmes) {
            return $passed->count() === 3;
        });
    }

    /** @test */
    public function test_ajout_user_programme_succes()
    {
        $user = User::factory()->create();
        $data = [
            'name' => 'Dupont',
            'prenom' => 'Axel',
            'email' => 'dupont@example.com',
            'password' => 'secret123',
            'numero_de_telephone' => '0601020304',
            'adresse_id' => null,
            'role_id' => null,
        ];

        $response = $this->actingAs($user)->post('/utilisateur-programme', $data);

        $response->assertRedirect('/utilisateur-programme');
        $response->assertSessionHas('success', 'User ajouté au programme !');
        $this->assertDatabaseHas('users', ['email' => 'dupont@example.com']);
    }


    /** @test */
    public function test_ajout_user_programme_erreur_log()
    {
        $user = User::factory()->create();
        // Données invalides (name manquant → DB constraint → exception → redirect error)
        $data = [
            'email' => 'erreur@example.com',
        ];

        $response = $this->actingAs($user)->post('/utilisateur-programme', $data);

        $response->assertRedirect('/utilisateur-programme');
        $response->assertSessionHas('error', 'Erreur lors de l\'ajout !');
    }
}
