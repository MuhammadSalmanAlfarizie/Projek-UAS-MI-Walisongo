<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@miwalisongo.test'],
            [
                'name' => 'Administrator',
                'password' => 'AdminLokal2026!',
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'siswa@miwalisongo.test'],
            [
                'name' => 'Siswa MI Walisongo',
                'password' => 'SiswaLokal2026!',
                'role' => 'siswa',
            ]
        );
    }
}