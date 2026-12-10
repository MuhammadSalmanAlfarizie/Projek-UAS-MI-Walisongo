<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;

class DashboardController extends Controller
{
    public function index()
    {
        $pengumumanTerbaru = Pengumuman::latest()
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('siswa.dashboard', compact(
            'pengumumanTerbaru'
        ));
    }
}