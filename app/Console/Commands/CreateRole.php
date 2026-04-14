<?php

namespace App\Console\Commands;

use Illuminate\Support\Facades\Log;
use App\Models\Role;
use Illuminate\Console\Command;
use Illuminate\console\view\components\TwoColumnDetail;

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
        $roles = ['Sportif', 'Coach'];
        foreach ($roles as $role) {
            try {
                Role::create(['nom' => $role]);
                $this->info("ROLE : $role ADDED");
            } catch (\Exception $e) {
                $this->error("ROLE : $role EXISTE");
            }
        }
    }
}
