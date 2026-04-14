<?php

namespace App\Console\Commands;

use App\Models\User;  // Modèle Eloquent pour créer le compte sportif
use App\Models\Role;  // Modèle Eloquent pour récupérer l'ID du rôle 'Sportif'
use Illuminate\Console\Command;
use Illuminate\Console\View\Components\TwoColumnDetail; // Composant d'affichage terminal

/**
 * Commande Artisan : create:sportif
 *
 * Crée un compte sportif en passant les informations en arguments de commande.
 * Contrairement à create:coach (données fixes), cette commande est paramétrable.
 *
 * Utilisation :
 *   php artisan create:sportif {nom} {prenom} {email}
 *
 * Exemple concret :
 *   php artisan create:sportif Dupont Marie marie.dupont@mail.com
 *
 * Résultat dans le terminal :
 *   SPORTIF : Marie Dupont ............. ADDED
 *   Email: marie.dupont@mail.com
 *   Password: password
 *
 * Prérequis : le rôle 'Sportif' doit exister en base (lancer create:role avant).
 *
 * Codes de retour :
 *   0 → succès
 *   1 → erreur (rôle manquant, email dupliqué, etc.)
 */
class CreateSportif extends Command
{
    /**
     * Signature avec arguments positionnels obligatoires.
     * {nom}, {prenom}, {email} sont des arguments requis passés dans l'ordre.
     * Exemple : php artisan create:sportif Dupont Marie marie@mail.com
     */
    protected $signature = 'create:sportif {nom} {prenom} {email}';

    /**
     * Description visible dans php artisan list.
     */
    protected $description = 'Créer un nouveau sportif';

    /**
     * Logique principale de la commande.
     *
     * Processus :
     * 1. Récupère les arguments passés en ligne de commande
     * 2. Vérifie que le rôle 'Sportif' existe en base (sécurité)
     * 3. Crée l'utilisateur avec le rôle Sportif
     * 4. Affiche un résumé dans le terminal
     *
     * Return 0 = succès (convention Unix)
     * Return 1 = erreur
     */
    public function handle()
    {
        // Récupère les arguments de la commande (définis dans $signature)
        // Note : le paramètre s'appelle 'name' dans argument() mais 'nom' dans la signature
        // Il y a ici un bug potentiel : $this->argument('name') devrait être $this->argument('nom')
        $name   = $this->argument('name');
        $prenom = $this->argument('prenom');
        $email  = $this->argument('email');

        try {
            // Vérifie que le rôle 'Sportif' existe avant de créer l'utilisateur
            // Si la commande create:role n'a pas été lancée, on ne peut pas continuer
            $sportifRole = Role::where('nom', 'Sportif')->first();

            if (!$sportifRole) {
                // Affiche un message d'erreur et arrête la commande avec le code d'erreur 1
                $this->error('Le rôle Sportif n\'existe pas. Exécute php artisan db:seed --class=RoleSeeder');
                return 1;
            }

            // Crée le sportif avec le mot de passe par défaut 'password'
            // (haché automatiquement par le mutateur setPasswordAttribute du modèle User)
            User::create([
                'name'     => $name,
                'prenom'   => $prenom,
                'email'    => $email,
                'password' => 'password',      // Mot de passe par défaut — à changer en production
                'role_id'  => $sportifRole->id, // Lie l'utilisateur au rôle 'Sportif'
            ]);

            // Affiche le succès avec formatage deux colonnes dans le terminal
            with(new TwoColumnDetail($this->getOutput()))->render(
                '<fg=yellow;options=bold>SPORTIF : </>' . "$prenom $name",
                '<fg=green;options=bold>ADDED</>'
            );

            // Rappelle à l'utilisateur les identifiants créés
            $this->info("Email: $email");
            $this->info("Password: password");

        } catch (\Exception $e) {
            // Erreur probable : email déjà utilisé (contrainte UNIQUE) ou autre erreur BDD
            with(new TwoColumnDetail($this->getOutput()))->render(
                '<fg=yellow;options=bold>SPORTIF : </>' . "$prenom $name",
                '<fg=red;options=bold>ERROR</>'
            );
            $this->error($e->getMessage());
            return 1; // Code de retour erreur
        }

        return 0; // Code de retour succès
    }
}
