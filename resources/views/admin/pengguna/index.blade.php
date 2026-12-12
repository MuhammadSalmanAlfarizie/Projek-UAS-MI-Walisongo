@extends('layout.app')

@section('title', 'Data Pengguna')

@section('content')

    <div class="page-heading">
        <h3>Data Pengguna</h3>
        <p class="text-subtitle text-muted">
            Daftar akun pengguna Sistem Informasi Akademik MI Walisongo.
        </p>
    </div>

    <div class="page-content">

        <!-- STATISTIK PENGGUNA -->

        <section class="row">

            <div class="col-12 col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">

                            <div class="col-4">
                                <div class="stats-icon purple">
                                    <i class="iconly-boldProfile"></i>
                                </div>
                            </div>

                            <div class="col-8">
                                <h6 class="text-muted font-semibold">
                                    Total Pengguna
                                </h6>

                                <h6 class="font-extrabold mb-0">
                                    {{ $totalUser }}
                                </h6>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">

                            <div class="col-4">
                                <div class="stats-icon blue">
                                    <i class="iconly-boldShield-Done"></i>
                                </div>
                            </div>

                            <div class="col-8">
                                <h6 class="text-muted font-semibold">
                                    Total Admin
                                </h6>

                                <h6 class="font-extrabold mb-0">
                                    {{ $totalAdmin }}
                                </h6>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">

                            <div class="col-4">
                                <div class="stats-icon green">
                                    <i class="iconly-boldAdd-User"></i>
                                </div>
                            </div>

                            <div class="col-8">
                                <h6 class="text-muted font-semibold">
                                    Akun Siswa
                                </h6>

                                <h6 class="font-extrabold mb-0">
                                    {{ $totalSiswa }}
                                </h6>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </section>

        <!-- TABEL PENGGUNA -->

        <section class="section">

            <div class="card">

                <div class="card-header">
                    <h4 class="card-title">
                        Daftar Pengguna
                    </h4>
                </div>

                <div class="card-body">

                    <!-- PENCARIAN -->

                    <form action="{{ route('admin.pengguna.index') }}" method="GET" class="mb-4">

                        <div class="row g-2">

                            <div class="col-md-5">

                                <input type="text" name="search" class="form-control"
                                    placeholder="Cari nama atau email..." value="{{ $search }}">

                            </div>

                            <div class="col-auto">

                                <button type="submit" class="btn btn-primary">

                                    <i class="bi bi-search"></i>
                                    Cari

                                </button>

                            </div>

                            <div class="col-auto">

                                <a href="{{ route('admin.pengguna.index') }}" class="btn btn-secondary">

                                    Reset

                                </a>

                            </div>

                        </div>

                    </form>

                    <!-- DATA PENGGUNA -->

                    <div class="table-responsive">

                        <table class="table table-hover">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pengguna</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Tanggal Registrasi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($users as $user)
                                    <tr>

                                        <td>
                                            {{ $users->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">

                                                <i class="bi bi-person-circle fs-4 me-2"></i>

                                                {{ $user->name }}

                                            </div>
                                        </td>

                                        <td>
                                            {{ $user->email }}
                                        </td>

                                        <td>

                                            @if ($user->role === 'admin')
                                                <span class="badge bg-primary">
                                                    Admin
                                                </span>
                                            @elseif ($user->role === 'siswa')
                                                <span class="badge bg-success">
                                                    Siswa
                                                </span>
                                            @endif

                                        </td>

                                        <td>
                                            {{ $user->created_at->format('d-m-Y') }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="text-center text-muted">

                                            Data pengguna tidak ditemukan.

                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <!-- PAGINATION -->

                    <div
                        class="d-flex justify-content-between
                            align-items-center flex-wrap mt-3">

                        <div class="text-muted mb-2">

                            Menampilkan
                            {{ $users->firstItem() ?? 0 }}
                            -
                            {{ $users->lastItem() ?? 0 }}
                            dari
                            {{ $users->total() }}
                            pengguna.

                        </div>

                        <div>
                            {{ $users->links() }}
                        </div>

                    </div>

                </div>

            </div>

        </section>

    </div>

@endsection
