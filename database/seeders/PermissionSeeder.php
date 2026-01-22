<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run()
    {
        $permissions = [
            'add person', 'edit person', 'delete person',
            'add lead', 'edit lead', 'delete lead','view list', 'view lead','search lead' , 'move lead ',   
            'add activity', 'edit activity', 'delete activity',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Admin role
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $adminRole->givePermissionTo(Permission::all());

        // Sales Owner role
        $salesOwnerRole = Role::firstOrCreate(['name' => 'Sales Owner']);
        $salesOwnerRole->givePermissionTo([
            'add person',
            'add lead',
            'add activity',
        ]);

        $this->command->info("Permissions and roles seeded successfully.");
    }
}
