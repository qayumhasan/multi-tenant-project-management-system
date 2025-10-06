<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Bouncer;

class PermissionSeeder extends Seeder
{
      /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define your permissions
        $permissions = [
            'company_create',
            'company_view',

            'project_create',
            'project_view',
            'project_edit',
            'project_delete',

            'task_create',
            'task_view',
            'task_edit',
            'task_delete',

            'scraped-view',
            'role-view',
            'user-view',
            'role-create',
        ];

        foreach ($permissions as $permission) {
            Bouncer::ability()->firstOrCreate([
                'name'  => $permission,
                'title' => ucfirst(str_replace('_', ' ', $permission)),
            ]);
        }
        $role = Bouncer::role()->firstOrCreate(['name' => 'super-admin']);

        foreach ($permissions as $ability) {
            Bouncer::allow($role)->to($ability);
        }
    }
}
