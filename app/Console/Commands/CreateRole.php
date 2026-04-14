<?php

namespace App\Console\Commands;

use Illuminate\Support\Facades\Log; // Facade Log pour journaliser les erreurs
use App\Models\Role;                // Modèle Eloquent pour créer les rôles
use Illuminate\Console\Command;
use Illuminate\Console\View\Components\TwoColumnDetail; // Composant d'affichage terminal en deux colonnes

/**
 * Commande Artisan : create:role
 *
 * Crée les deux rôles de base de l'application : 'Sportif' et 'Coach'.
 * Cette commande doit être exécutée EN PREMIER lors de l'initialisation
 * car les autres commandes (create:coach, create:sportif) et les seeders
 * dépendent de l'existence de ces rôles.
 *
 * Utilisation :
 *   php artisan create:role
 *
 * Résultat dans le terminal :
 *   ROLE : Sportif ............. ADDED   (si créé avec succès)
 *   ROLE : Coach   ............. ADDED
 *   ROLE : Sportif ............. EXISTE  (si le rôle existait déjà)
 *
 * Note : la table 'roles' a une contrainte UNIQUE sur la colonne 'nom',
 * donc si on relance la commande, une exception sera levée et affichée en rouge.
 */
class CreateRole extends Command
{
    /**
     * Signature de la commande : aucun argument requis.
     */
    protected $signature = 'create:role';

    /**
     * Description visible dans php artisan list.
     */
    protected $description = 'Création des rôles';

    /**
     * Logique principale de la commande.
     *
     * Itère sur la liste des rôles à créer.
     * Chaque rôle est inséré individuellement avec gestion d'erreur indépendante :
     * si 'Sportif' échoue, on continue quand même avec 'Coach'.
     */
    public function handle()
    {
        // Tableau des rôles à créer (correspond aux valeurs attendues dans toute l'application)
        $roles = ['Sportif', 'Coach'];

        foreach ($roles as $role) {
            try {
                // Insère le rôle en base — échoue si 'nom' existe déjà (contrainte UNIQUE)
                // SQL : INSERT INTO roles (nom) VALUES ('Sportif')
                Role::create(['nom' => $role]);

                // Affiche le succès avec formatage coloré dans le terminal
                with(new TwoColumnDetail($this->getOutput()))->render(
                    '<fg=yellow;options=bold>ROLE : </>' . $role,
                    '<fg=green;options=bold>ADDED</>'
                );
            } catch (\Exception $e) {
                // Le rôle existe probablement déjà (violation de contrainte UNIQUE)
                Log::error("Erreur lors de la création du rôle $role : " . $e->getMessage());

                // Affiche l'échec en rouge dans le terminal
                with(new TwoColumnDetail($this->getOutput()))->render(
                    '<fg=yellow;options=bold>ROLE : </>' . $role,
                    '<fg=red;options=bold>EXISTE</>'
                );
            }
        }
    }
}
