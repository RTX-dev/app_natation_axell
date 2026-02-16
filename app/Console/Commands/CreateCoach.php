<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\console\view\components\TwoColumnDetail;

class CreateCoach extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:coach';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $roles = Role::where('nom', 'coach')->get();
        var_dump($roles);
        try{
            User::create([
                'name' => 'Leroy',
                'prenom' => 'Axel',
                'email' => 'axel.leroy@mail.com',
                'password' => bcrypt('password'),
                'role_id' => 1, // Coach role
            ]);
            with(new TwoColumnDetail($this->getOutput()))->render(
                '<fg=yellow;options=bold>COACH : </>' . 'Axel Leroy',
                '<fg=green;options=bold>ADDED</>'
               );
        } catch (\Exception $e) {
            with(new TwoColumnDetail($this->getOutput()))->render(
                '<fg=yellow;options=bold>COACH : </>' . 'Axel Leroy',
                '<fg=red;options=bold>EXIST</>'
               );
        }
    }
}
