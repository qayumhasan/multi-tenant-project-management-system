<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create superadmin user if it doesn't exist
        User::firstOrCreate(
            ['email' => 'superadmin@softcrafty.com'],
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@softcrafty.com',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
                'company_id' => null, // Superadmin doesn't belong to any specific company
            ]
        );
    }
}
