<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use Illuminate\Database\Seeder;

class JadwalPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        $kelas = Kelas::orderBy('tingkat')->get();
        $guru = Guru::orderBy('id')->get();

        $pelajaran = [
            'Matematika',
            'Bahasa Indonesia',
            'Pendidikan Agama Islam',
            'Pendidikan Pancasila',
            'Bahasa Inggris',
            'PJOK',
        ];

        $hari = [
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu',
        ];

        foreach ($kelas as $index => $dataKelas) {
            foreach ($pelajaran as $i => $mapel) {
                JadwalPelajaran::updateOrCreate(
                    [
                        'kelas_id' => $dataKelas->id,
                        'hari' => $hari[$i],
                        'jam_mulai' => '07:00:00',
                    ],
                    [
                        'guru_id' => $guru[
                            ($index + $i) % $guru->count()
                        ]->id,
                        'mata_pelajaran' => $mapel,
                        'jam_selesai' => '08:00:00',
                    ]
                );
            }
        }
    }
}