<?php

namespace App\Console\Commands;

use Illuminate\Support\Facades\Log;
use App\Models\Role;
use Illuminate\Console\Command;
use Illuminate\Console\View\Components\TwoColumnDetail;

class CreateRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:role';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Création des rôles';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $roles=['Sportif', 'Coach'];
        foreach ($roles as $role) {
           try {
               Role::create(['nom'=>$role]);
               with(new TwoColumnDetail($this->getOutput()))->render(
                '<fg=yellow;options=bold>ROLE : </>' . $role,
                '<fg=green;options=bold>ADDED</>'
               );
           } catch (\Exception $e) {
            Log::error("Erreur lors de la création du rôle $role : " . $e->getMessage());
            with(new TwoColumnDetail($this->getOutput()))->render(
                '<fg=yellow;options=bold>ROLE : </>' . $role,
                '<fg=red;options=bold>EXISTE</>'
               );
           }
        }
    }
}
