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
        $programmes = Programme::factory()->count(3)->create();

        // Act : appelle la route
        $response = $this->get('/user-programme');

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
        $data = [
            'name' => 'Dupont',
            'prenom' => 'Axel',
            'email' => 'dupont@example.com',
            'mot_de_passe' => 'secret123',
            'numero_de_telephone' => '0601020304',
            'adresse_id' => null,
            'role_id' => null,
        ];

        $response = $this->post('/user-programme', $data);

        $response->assertRedirect('/user-programme');
        $response->assertSessionHas('success', 'User ajouté au programme !');
        $this->assertDatabaseHas('users', ['email' => 'dupont@example.com']);
    }


    /** @test */
    public function test_ajout_user_programme_erreur_log()
    {
        // Simule une erreur sur create()
        $this->mock(User::class, function ($mock) {
            $mock->shouldReceive('create')->andThrow(new \Exception('Erreur test'));
        });

        $data = [
            'nom' => 'Erreur',
            'email' => 'erreur@example.com',
        ];

        $response = $this->post('/user-programme', $data);

        $response->assertRedirect('/user-programme');
        $response->assertSessionHas('error', 'Erreur lors de l\'ajout !');
    }
}
