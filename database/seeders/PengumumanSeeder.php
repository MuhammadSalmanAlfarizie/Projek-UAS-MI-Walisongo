<?php

namespace Database\Seeders;

use App\Models\Pengumuman;
use Illuminate\Database\Seeder;

class PengumumanSeeder extends Seeder
{
    public function run(): void
    {
        $pengumuman = [
            [
                'judul' => 'Selamat Datang di MI Walisongo',
                'isi' => 'Selamat datang di Sistem Informasi Akademik MI Walisongo.',
            ],
            [
                'judul' => 'Kegiatan Jumat Bersih',
                'isi' => 'Seluruh siswa diharapkan mengikuti kegiatan Jumat Bersih di lingkungan sekolah.',
            ],
            [
                'judul' => 'Informasi Kegiatan Pembelajaran',
                'isi' => 'Siswa diharapkan mengikuti kegiatan pembelajaran sesuai jadwal yang telah ditentukan.',
            ],
        ];

        foreach ($pengumuman as $data) {
            Pengumuman::updateOrCreate(
                ['judul' => $data['judul']],
                [
                    'user_id' => null,
                    'isi' => $data['isi'],
                ]
            );
        }
    }
}