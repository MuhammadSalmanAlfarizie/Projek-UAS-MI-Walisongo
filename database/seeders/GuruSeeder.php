<?php

namespace Database\Seeders;

use App\Models\Guru;
use Illuminate\Database\Seeder;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $guru = [
            [
                'nip' => 'G001',
                'nama_guru' => 'Ahmad Fauzi',
                'jenis_kelamin' => 'L',
            ],
            [
                'nip' => 'G002',
                'nama_guru' => 'Siti Aminah',
                'jenis_kelamin' => 'P',
            ],
            [
                'nip' => 'G003',
                'nama_guru' => 'Muhammad Rizki',
                'jenis_kelamin' => 'L',
            ],
            [
                'nip' => 'G004',
                'nama_guru' => 'Nur Aisyah',
                'jenis_kelamin' => 'P',
            ],
            [
                'nip' => 'G005',
                'nama_guru' => 'Abdul Rahman',
                'jenis_kelamin' => 'L',
            ],
            [
                'nip' => 'G006',
                'nama_guru' => 'Dewi Rahmawati',
                'jenis_kelamin' => 'P',
            ],
        ];

        foreach ($guru as $data) {
            Guru::updateOrCreate(
                ['nip' => $data['nip']],
                $data
            );
        }
    }
}