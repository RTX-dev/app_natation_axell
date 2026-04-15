<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Exercice;
use App\Models\Programme;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ExerciceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Vérifie que l'exercice peut être créé avec les champs fillables.
     */
    public function test_exercice_creation()
    {
        $data = [
            'nom_exercice' => 'Pompes',
            'description' => 'Exercice pour le haut du corps',
            'type_exercice' => 'endurance',
        ];

        $exercice = Exercice::create($data);

        $this->assertDatabaseHas('exercices', [
            'id' => $exercice->id,
            'nom_exercice' => 'Pompes',
        ]);
    }

    /**
     * Vérifie que la relation programmes fonctionne correctement.
     */
    public function test_exercice_programmes_relation()
    {
        $programme = Programme::factory()->create();
        $exercice = Exercice::factory()->create();

        // Attacher le programme à l'exercice avec la durée
        $exercice->programmes()->attach($programme->id, ['duree' => 30]);

        // Récupérer la relation
        $relatedProgrammes = $exercice->programmes;

        // Assertions
        $this->assertTrue($relatedProgrammes->contains($programme));
        $this->assertEquals(30, $relatedProgrammes->first()->pivot->duree);
    }

    /**
     * Vérifie que la factory fonctionne correctement.
     */
    public function test_exercice_factory()
    {
        $exercice = Exercice::factory()->create();

        $this->assertDatabaseHas('exercices', [
            'id' => $exercice->id,
        ]);
    }
}
