<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Administrator', 'description' => 'System administrator', 'is_active' => true]
        );

        // The default admin may already exist with a different email.
        if ($adminRole->users()->exists()) {
            return;
        }

        User::firstOrCreate(
            ['email' => 'admin@coffee.test'],
            [
                'name' => 'System Admin',
                'first_name' => 'System',
                'last_name' => 'Admin',
                'role_id' => $adminRole->id,
                'password' => 'admin12345',
                'email_verified_at' => now(),
            ]
        );
    }
}
