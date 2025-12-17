<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Role;
use Illuminate\Console\Command;
use Illuminate\Console\View\Components\TwoColumnDetail;

class CreateSportif extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:sportif {name} {prenom} {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Créer un nouveau sportif';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $prenom = $this->argument('prenom');
        $email = $this->argument('email');

        try {
            // Récupérer l'ID du rôle Sportif
            $sportifRole = Role::where('nom', 'Sportif')->first();

            if (!$sportifRole) {
                $this->error('Le rôle Sportif n\'existe pas. Exécute php artisan db:seed --class=RoleSeeder');
                return 1;
            }

            User::create([
                'name' => $name,
                'prenom' => $prenom,
                'email' => $email,
                'password' => bcrypt('password'), // Mot de passe par défaut
                'role_id' => $sportifRole->id,
            ]);

            with(new TwoColumnDetail($this->getOutput()))->render(
                '<fg=yellow;options=bold>SPORTIF : </>' . "$prenom $name",
                '<fg=green;options=bold>ADDED</>'
            );

            $this->info("Email: $email");
            $this->info("Password: password");

        } catch (\Exception $e) {
            with(new TwoColumnDetail($this->getOutput()))->render(
                '<fg=yellow;options=bold>SPORTIF : </>' . "$prenom $name",
                '<fg=red;options=bold>ERROR</>'
            );
            $this->error($e->getMessage());
            return 1;
        }

        return 0;
    }
}