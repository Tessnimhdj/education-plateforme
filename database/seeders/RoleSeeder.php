<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Vérifiez si le rôle "admin" existe, sinon créez-le
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        
        Role::firstOrCreate(['name' => 'student']);
        Role::firstOrCreate(['name' => 'teacher']);

        $admin = User::create([
            'name' => 'admin',
            'lastname' => 'admin',
            'phone' => 'admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin@admin.com'),
        ]);
        $user = User::create([
            'name' => 'تسنيم',
            'lastname' => 'تسنيم',
            'phone' => '0780125441',
            'email' => 'tasnim@tasnim.com',
            'niveau' => 'ابتدائي',
            'password' => Hash::make('tasnim@tasnim.com'),
            'wilaya_id' => 9,
            'commune_id' => 9,
        ]);

        $user->assignRole('student');

        // Assignez le rôle "admin" à l'utilisateur si trouvé
        if ($admin) {
            $admin->assignRole($adminRole);
        }
    }
}
