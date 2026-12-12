<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AkademikController extends Controller
{
    public function dataDiri(Request $request)
    {
        $siswa = $request->user()
            ->siswa()
            ->with('kelas')
            ->first();

        return view('siswa.data-diri', compact('siswa'));
    }

    public function kelasSaya(Request $request)
    {
        $siswa = $request->user()
            ->siswa()
            ->with('kelas')
            ->first();

        $kelas = $siswa?->kelas;

        return view('siswa.kelas', compact(
            'siswa',
            'kelas'
        ));
    }

    public function jadwal(Request $request)
    {
        $siswa = $request->user()
            ->siswa()
            ->with('kelas')
            ->first();

        $jadwal = collect();

        if ($siswa && $siswa->kelas_id) {

            $jadwal = JadwalPelajaran::with('guru')
                ->where('kelas_id', $siswa->kelas_id)
                ->orderBy('hari')
                ->orderBy('jam_mulai')
                ->get();

        }

        return view('siswa.jadwal', compact(
            'siswa',
            'jadwal'
        ));
    }

    public function pengumuman()
    {
        $pengumuman = Pengumuman::latest()
            ->orderByDesc('id')
            ->paginate(10);

        return view('siswa.pengumuman', compact(
            'pengumuman'
        ));
    }

    public function foto(Request $request)
    {
        $siswa = $request->user()->siswa;

        abort_unless(
            $siswa &&
            $siswa->foto &&
            Storage::disk('local')->exists($siswa->foto),
            404
        );

        return Storage::disk('local')->response(
            $siswa->foto,
            null,
            ['Cache-Control' => 'private, no-store']
        );
    }
}