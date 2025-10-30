<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class SetupRolesAndPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:setup-roles-and-permissions';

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
        // Création d'un rôle et d'une permission
        $role = Role::create(['name' => 'admin']);
        $permission = Permission::create(['name' => 'edit articles']);

        // Attribution de permission au rôle
        $role->givePermissionTo($permission);

        // Attribution d'un rôle à un utilisateur
        $user = User::find(1); // Remplace 1 par l'ID de ton utilisateur
        if ($user) {
            $user->assignRole('admin');
        }

        $this->info('Rôles et permissions créés avec succès !');
    
    }
}
