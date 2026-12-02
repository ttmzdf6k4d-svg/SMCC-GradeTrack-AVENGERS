<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@smcc.edu.ph'],
            [
                'name' => 'SMCC Administrator',
                'password' => Hash::make('SMCC-Admin-Change-2026!'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );
    }
}
