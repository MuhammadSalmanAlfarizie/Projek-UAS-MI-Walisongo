<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        if (Siswa::count() === 0) {
            Siswa::factory()->count(30)->create();
        }
    }
}