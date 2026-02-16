<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Programme;
use App\Models\Exercice;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProgrammeControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function form_ajout_programme_affiche_la_vue()
    {
        $exercice = Exercice::factory()->create();

        $response = $this->get('/ajout-programme');

        $response->assertStatus(200);
        $response->assertViewIs('ajout-programme-modern');
        $response->assertViewHas('exercices');
    }

    /** @test */
    public function ajout_programme_reussite()
    {
        $exercice = Exercice::factory()->create();

        $data = [
            'titre' => 'Programme Test',
            'date_debut' => now()->toDateString(),
            'date_fin' => now()->addDays(7)->toDateString(),
            'exercices' => [$exercice->id],
        ];

        $response = $this->post('/ajout-programme', $data);

        $response->assertRedirect('/ajout-programme');
        $response->assertSessionHas('success', 'Programme ajouté !');

        $this->assertDatabaseHas('programmes', ['titre' => 'Programme Test']);
        $this->assertDatabaseHas('exercice_programme', ['exercice_id' => $exercice->id]);
    }

    /** @test */
    public function ajout_programme_donnees_invalides()
    {
        $data = []; // données vides pour déclencher la validation

        $response = $this->post('/ajout-programme', $data);

        $response->assertSessionHasErrors([
            'titre',
            'date_debut',
            'date_fin',
        ]);
    }

    /** @test */
    public function form_modifier_programme_affiche_la_vue()
    {
        $programme = Programme::factory()->create();
        $exercice = Exercice::factory()->create();

        $response = $this->get("/modifier-programme/{$programme->id}");

        $response->assertStatus(200);
        $response->assertViewIs('ajout-programme-modern');
        $response->assertViewHas('programme');
        $response->assertViewHas('exercices');
    }

    /** @test */
    public function modifier_programme_reussite()
    {
        $programme = Programme::factory()->create();
        $exercice = Exercice::factory()->create();

        $data = [
            'programme_id' => $programme->id,
            'titre' => 'Programme Modifié',
            'date_debut' => now()->toDateString(),
            'date_fin' => now()->addDays(10)->toDateString(),
            'exercices' => [$exercice->id],
        ];

        $response = $this->post('/modifier-programme', $data);

        $response->assertRedirect('/ajout-programme');
        $response->assertSessionHas('success', 'Programme modifié !');

        $this->assertDatabaseHas('programmes', ['id' => $programme->id, 'titre' => 'Programme Modifié']);
        $this->assertDatabaseHas('exercice_programme', ['exercice_id' => $exercice->id]);
    }

    /** @test */
    public function modifier_programme_donnees_invalides()
    {
        $programme = Programme::factory()->create();

        $data = [
            'programme_id' => $programme->id,
            'titre' => '',
            'date_debut' => '',
            'date_fin' => '',
            'exercices' => null,
        ];

        $response = $this->post('/modifier-programme', $data);

        $response->assertSessionHasErrors([
            'titre',
            'date_debut',
            'date_fin',
        ]);
    }

    /** @test */
    public function modifier_programme_non_trouve()
    {
        $data = [
            'programme_id' => 9999, // id inexistant
            'titre' => 'Programme Inexistant',
            'date_debut' => now()->toDateString(),
            'date_fin' => now()->addDays(10)->toDateString(),
            'exercices' => [],
        ];

        $response = $this->post('/modifier-programme', $data);

        $response->assertRedirect('/ajout-programme');
        $response->assertSessionHas('error', 'Programme non trouvé !');
    }
}
