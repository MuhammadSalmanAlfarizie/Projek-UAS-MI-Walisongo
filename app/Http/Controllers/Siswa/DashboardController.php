<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $siswa = $request->user()
            ->siswa()
            ->with('kelas')
            ->first();

        $totalJadwal = 0;

        if ($siswa && $siswa->kelas_id) {

            $totalJadwal = JadwalPelajaran::where(
                'kelas_id',
                $siswa->kelas_id
            )->count();

        }

        $totalPengumuman = Pengumuman::count();

        $pengumumanTerbaru = Pengumuman::latest()
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('siswa.dashboard', compact(
            'siswa',
            'totalJadwal',
            'totalPengumuman',
            'pengumumanTerbaru'
        ));
    }
}