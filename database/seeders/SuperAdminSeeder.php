<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // ensure role name is consistent
        Role::firstOrCreate(['name' => 'super_admin']);

        $email = env('SUPER_ADMIN_EMAIL', 'adminportaltheta@gmail.com');
        $password = env('SUPER_ADMIN_PASSWORD', 'Alumniportal123!');

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Super Admin',
                'password' => Hash::make($password),
                'status' => 'active',
            ]
        );

        if (! $user->hasRole('super_admin')) {
            $user->assignRole('super_admin');
        }

        $this->command->info("Super admin: {$email} (password: use SUPER_ADMIN_PASSWORD env var or default)");
    }
}
