<?php

namespace Tests\Feature\Commands;

use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateCoachCommandTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que la commande crée un coach avec succès
     */
    public function test_command_creates_coach_successfully()
    {
        // Créer le rôle Coach avec le modèle Role
        Role::factory()->create([
            'id' => 1,
            'nom' => 'Coach'
        ]);

        // Vérifier qu'aucun utilisateur n'existe au départ
        $this->assertDatabaseMissing('users', [
            'email' => 'axel.leroy@mail.com'
        ]);

        // Exécuter la commande
        $this->artisan('create:coach')
            ->assertExitCode(0);

        // Vérifier que l'utilisateur a été créé
        $this->assertDatabaseHas('users', [
            'name' => 'Leroy',
            'prenom' => 'Axel',
            'email' => 'axel.leroy@mail.com',
            'role_id' => 1,
        ]);

        // Vérifier que le mot de passe est hashé
        $user = User::where('email', 'axel.leroy@mail.com')->first();
        $this->assertNotNull($user);
        $this->assertNotEquals('password', $user->password);
    }

    /**
     * Test que la commande gère correctement un coach déjà existant
     */
    public function test_command_handles_existing_coach()
    {
        // Créer le rôle Coach avec le modèle Role
        Role::factory()->create([
            'id' => 1,
            'nom' => 'Coach'
        ]);

        // Créer le coach en premier
        User::create([
            'name' => 'Leroy',
            'prenom' => 'Axel',
            'email' => 'axel.leroy@mail.com',
            'password' => bcrypt('password'),
            'role_id' => 1,
        ]);

        // Exécuter la commande à nouveau
        $this->artisan('create:coach')
            ->assertExitCode(0);

        // Vérifier qu'il n'y a toujours qu'un seul coach avec cet email
        $this->assertEquals(1, User::where('email', 'axel.leroy@mail.com')->count());
    }
}