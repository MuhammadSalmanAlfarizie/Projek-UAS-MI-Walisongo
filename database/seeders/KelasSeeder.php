<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        for ($tingkat = 1; $tingkat <= 6; $tingkat++) {
            Kelas::updateOrCreate(
                ['nama_kelas' => 'Kelas ' . $tingkat],
                ['tingkat' => $tingkat]
            );
        }
    }
}