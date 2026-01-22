<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // 1️⃣ Create Roles
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $salesOwnerRole = Role::firstOrCreate(['name' => 'Sales Owner']);

        // 2️⃣ Assign all permissions to Admin
        $adminRole->syncPermissions(Permission::all());

        // 3️⃣ Create Admin User
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@crm.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
            ]
        );
        $adminUser->assignRole($adminRole);

        $this->command->info('Admin user created with role Admin.');

        // 4️⃣ Create Sales Owner Users
        $salesOwners = [
            ['name' => 'John Doe', 'email' => 'john@crm.com'],
            ['name' => 'Jane Smith', 'email' => 'jane@crm.com'],
            ['name' => 'Bob Johnson', 'email' => 'bob@crm.com'],
        ];

        foreach ($salesOwners as $owner) {
            $user = User::firstOrCreate(
                ['email' => $owner['email']],
                [
                    'name' => $owner['name'],
                    'password' => Hash::make('password123'), // default password
                ]
            );

            $user->assignRole($salesOwnerRole);
        }

        $this->command->info('Sales Owner users created and assigned roles successfully.');
    }
}
