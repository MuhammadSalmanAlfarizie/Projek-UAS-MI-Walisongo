<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController
    as AdminDashboardController;

use App\Http\Controllers\Siswa\DashboardController
    as SiswaDashboardController;

use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\JadwalPelajaranController;
use App\Http\Controllers\Admin\PengumumanController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [
        AdminDashboardController::class,
        'index'
    ])->name('dashboard');

    Route::get('/siswa/{siswa}/foto', [
        SiswaController::class,
        'foto'
    ])->name('siswa.foto');

    Route::get('/guru/{guru}/foto', [
        GuruController::class,
        'foto'
    ])->name('guru.foto');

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

});

Route::prefix('siswa')->name('siswa.')->group(function () {

    Route::get('/dashboard', [
        SiswaDashboardController::class,
        'index'
    ])->name('dashboard');

});