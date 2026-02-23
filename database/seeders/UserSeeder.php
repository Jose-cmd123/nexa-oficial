<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
        ['email' => 'admin@crm.com'],
        [
            'name' => 'Admin CRM',
            'password' => Hash::make('ADMIN123'),
            'role' => 'admin',
            'active' => true
        ]
        );

        User::updateOrCreate(
        ['email' => 'vendedor@crm.com'],
        [
            'name' => 'Vendedor CRM',
            'password' => Hash::make('VENDEDOR123'),
            'role' => 'vendedor',
            'active' => true
        ]
        );

        User::updateOrCreate(
        ['email' => 'bodega@crm.com'],
        [
            'name' => 'Bodega CRM',
            'password' => Hash::make('BODEGA123'),
            'role' => 'vendedor',
            'active' => true
        ]
        );
    }
}
