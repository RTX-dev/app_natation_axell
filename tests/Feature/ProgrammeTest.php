<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Programme;
use App\Models\Exercice;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProgrammeTest extends TestCase
{
    use RefreshDatabase;

    public function test_programme_exercices_relation()
    {
        // Création via factories
        $programme = Programme::factory()->create();
        $exercice = Exercice::factory()->create();

        // Attache l'exercice au programme
        $programme->exercices()->attach($exercice->id, ['duree' => 45]);

        // Récupère la relation
        $relatedExercices = $programme->exercices;

        // Assertions
        $this->assertTrue($relatedExercices->contains($exercice));
        $this->assertEquals(45, $relatedExercices->first()->pivot->duree);
    }
}
