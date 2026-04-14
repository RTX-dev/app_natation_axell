<?php

namespace App\Console\Commands;

use App\Models\Role;  // Modèle Eloquent pour récupérer l'ID du rôle 'Coach'
use App\Models\User;  // Modèle Eloquent pour créer le compte coach
use Illuminate\Console\Command;
use Illuminate\Console\View\Components\TwoColumnDetail; // Composant d'affichage en deux colonnes dans le terminal

/**
 * Commande Artisan : create:coach
 *
 * Crée un compte coach par défaut (Axel Leroy) en base de données.
 * Cette commande est utile pour initialiser rapidement l'environnement
 * de développement ou de démonstration sans passer par l'interface web.
 *
 * Utilisation :
 *   php artisan create:coach
 *
 * Résultat dans le terminal :
 *   COACH : Axel Leroy ............. ADDED   (si créé)
 *   COACH : Axel Leroy ............. EXIST   (si l'email existe déjà)
 */
class CreateCoach extends Command
{
    /**
     * Signature de la commande Artisan.
     * 'create:coach' est la commande à taper dans le terminal.
     * Ici sans argument car le coach créé est fixe (Axel Leroy).
     */
    protected $signature = 'create:coach';

    /**
     * Description affichée dans la liste des commandes (php artisan list).
     */
    protected $description = 'Command description';

    /**
     * Logique principale exécutée lors de l'appel de la commande.
     *
     * Processus :
     * 1. Récupère l'ID du rôle 'Coach' en base de données
     * 2. Crée l'utilisateur coach avec des données fixes
     * 3. Affiche un message de succès ou d'échec dans le terminal
     *
     * Le mutateur setPasswordAttribute() du modèle User hachera automatiquement
     * le mot de passe 'password' avant l'insertion en base.
     */
    public function handle()
    {
        // Récupère tous les coaches (variable non utilisée ensuite — vestige du développement)
        $roles = Role::where('nom', 'coach')->get();

        try {
            // Crée un utilisateur coach avec des données fixes
            User::create([
                'name'     => 'Leroy',
                'prenom'   => 'Axel',
                'email'    => 'axel.leroy@mail.com',
                'password' => 'password', // Haché automatiquement par le mutateur setPasswordAttribute
                // Récupère l'ID du rôle 'Coach' (sensible à la casse : 'Coach' avec majuscule)
                'role_id'  => Role::where('nom', 'Coach')->first()->id,
            ]);

            // Affiche un message "ADDED" en vert dans le terminal avec formatage deux colonnes
            with(new TwoColumnDetail($this->getOutput()))->render(
                '<fg=yellow;options=bold>COACH : </>' . 'Axel Leroy',
                '<fg=green;options=bold>ADDED</>'
            );
        } catch (\Exception $e) {
            // En cas d'exception (ex: violation de contrainte UNIQUE sur l'email),
            // affiche "EXIST" en rouge pour indiquer que le coach existe déjà
            with(new TwoColumnDetail($this->getOutput()))->render(
                '<fg=yellow;options=bold>COACH : </>' . 'Axel Leroy',
                '<fg=red;options=bold>EXIST</>'
            );
        }
    }
}
