@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Dashboard Admin')

@section('content')

    <div class="page-heading">
        <h3>Dashboard Admin</h3>
        <p class="text-subtitle text-muted">
            Sistem Informasi Akademik MI Walisongo
        </p>
    </div>

    <div class="page-content">
        <section class="row">

            {{-- Total Siswa --}}
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row align-items-center">

                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon purple mb-2">
                                    <i class="iconly-boldProfile"></i>
                                </div>
                            </div>

                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">
                                    Total Siswa
                                </h6>
                                <h6 class="font-extrabold mb-0">
                                    {{ $totalSiswa }}
                                </h6>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Guru --}}
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row align-items-center">

                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon blue mb-2">
                                    <i class="iconly-boldAdd-User"></i>
                                </div>
                            </div>

                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">
                                    Total Guru
                                </h6>
                                <h6 class="font-extrabold mb-0">
                                    {{ $totalGuru }}
                                </h6>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Kelas --}}
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row align-items-center">

                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon green mb-2">
                                    <i class="iconly-boldHome"></i>
                                </div>
                            </div>

                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">
                                    Total Kelas
                                </h6>
                                <h6 class="font-extrabold mb-0">
                                    {{ $totalKelas }}
                                </h6>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Pengumuman --}}
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row align-items-center">

                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon red mb-2">
                                    <i class="iconly-boldNotification"></i>
                                </div>
                            </div>

                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">
                                    Pengumuman
                                </h6>
                                <h6 class="font-extrabold mb-0">
                                    {{ $totalPengumuman }}
                                </h6>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </section>

        {{-- Sambutan Admin --}}
        <div class="card">
            <div class="card-body">
                <h4>Selamat Datang, Admin!</h4>
                <p class="mb-0">
                    Kelola data siswa, guru, kelas,
                    jadwal pelajaran, dan pengumuman
                    MI Walisongo melalui sistem ini.
                </p>
            </div>
        </div>

        {{-- Pengumuman Terbaru --}}
        <div class="card">
            <div class="card-header">
                <h4>Pengumuman Terbaru</h4>
            </div>

            <div class="card-body">

                @forelse ($pengumumanTerbaru as $item)
                    <div class="border-bottom pb-3 mb-3">
                        <h6>{{ $item->judul }}</h6>

                        <small class="text-muted">
                            {{ $item->created_at->format('d-m-Y') }}
                        </small>

                        <p class="mt-2 mb-0">
                            {{ $item->isi }}
                        </p>
                    </div>

                @empty

                    <p class="text-muted">
                        Belum ada pengumuman.
                    </p>
                @endforelse

            </div>
        </div>

    </div>

@endsection
