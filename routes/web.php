
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Admin\DashboardController
    as AdminDashboardController;

use App\Http\Controllers\Siswa\DashboardController
    as SiswaDashboardController;

use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\JadwalPelajaranController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SiswaAkunController;
use App\Http\Controllers\Siswa\AkademikController;

// HALAMAN UTAMA

Route::get('/', function () {
    return redirect()->route('login');
});

// REDIRECT DASHBOARD BERDASARKAN ROLE

Route::get('/dashboard', function () {

    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    if (auth()->user()->isSiswa()) {
        return redirect()->route('siswa.dashboard');
    }

    abort(403);

})->middleware('auth')->name('dashboard');

// PROFIL PENGGUNA

Route::middleware('auth')->group(function () {

    Route::get('/profile', [
        ProfileController::class, 'edit'
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class, 'update'
    ])->name('profile.update');

});

// POV ADMIN

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', [
            AdminDashboardController::class, 'index'
        ])->name('dashboard');

        Route::get('/siswa/{siswa}/foto', [
            SiswaController::class, 'foto'
        ])->name('siswa.foto');

        Route::get('/guru/{guru}/foto', [
            GuruController::class, 'foto'
        ])->name('guru.foto');

        Route::get('/siswa/{siswa}/akun', [
            SiswaAkunController::class, 'edit'
        ])->name('siswa.akun.edit');

        Route::put('/siswa/{siswa}/akun', [
            SiswaAkunController::class, 'update'
        ])->name('siswa.akun.update');

        Route::resource('siswa', SiswaController::class)
            ->parameters(['siswa' => 'siswa']);

        Route::resource('guru', GuruController::class)
            ->parameters(['guru' => 'guru']);

        Route::resource('kelas', KelasController::class)
            ->parameters(['kelas' => 'kelas']);

        Route::resource('jadwal', JadwalPelajaranController::class)
            ->parameters(['jadwal' => 'jadwal']);

        Route::resource('pengumuman', PengumumanController::class)
            ->parameters(['pengumuman' => 'pengumuman']);

        Route::get('/pengguna', [
            UserController::class, 'index'
        ])->name('pengguna.index');

    });

// POV SISWA

Route::prefix('siswa')
    ->name('siswa.')
    ->middleware(['auth', 'role:siswa'])
    ->group(function () {

        Route::get('/dashboard', [
            SiswaDashboardController::class, 'index'
        ])->name('dashboard');

        Route::get('/data-diri', [
            AkademikController::class, 'dataDiri'
        ])->name('data-diri');

        Route::get('/kelas', [
            AkademikController::class, 'kelasSaya'
        ])->name('kelas');

        Route::get('/jadwal', [
            AkademikController::class, 'jadwal'
        ])->name('jadwal');

        Route::get('/pengumuman', [
            AkademikController::class, 'pengumuman'
        ])->name('pengumuman');

        Route::get('/foto', [
            AkademikController::class, 'foto'
        ])->name('foto');

    });

// AUTENTIKASI BREEZE

require __DIR__.'/auth.php';
