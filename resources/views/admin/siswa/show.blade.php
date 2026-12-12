@extends('layout.app')

@section('title', 'Detail Data Siswa')

@section('content')

    <div class="page-heading">

        <h3>Detail Data Siswa</h3>

        <p class="text-subtitle text-muted">
            Informasi lengkap data akademik dan akun siswa.
        </p>

    </div>

    <div class="page-content">

        <section class="section">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row">

                <!-- FOTO DAN IDENTITAS SISWA -->

                <div class="col-12 col-lg-4">

                    <div class="card">

                        <div class="card-body text-center">

                            @if ($siswa->foto)
                                <img src="{{ route('admin.siswa.foto', $siswa) }}" alt="Foto Siswa" class="rounded-circle"
                                    style="width:150px;
                                        height:150px;
                                        object-fit:cover;">
                            @else
                                <i class="bi bi-person-circle text-primary" style="font-size:120px;"></i>
                            @endif

                            <h4 class="mt-3">
                                {{ $siswa->nama_siswa }}
                            </h4>

                            <p class="text-muted">
                                NIS: {{ $siswa->nis }}
                            </p>

                            <span class="badge bg-primary">

                                {{ $siswa->kelas?->nama_kelas ?? 'Belum Memiliki Kelas' }}

                            </span>

                            <hr>

                            @if ($siswa->user)
                                <span class="badge bg-success">
                                    Akun Terhubung
                                </span>
                            @else
                                <span class="badge bg-warning">
                                    Akun Belum Terhubung
                                </span>
                            @endif

                        </div>

                    </div>

                </div>

                <!-- DETAIL DATA SISWA -->

                <div class="col-12 col-lg-8">

                    <div class="card">

                        <div class="card-header">

                            <h4 class="card-title">
                                Informasi Akademik
                            </h4>

                        </div>

                        <div class="card-body">

                            <div class="table-responsive">

                                <table class="table table-bordered">

                                    <tr>
                                        <th width="35%">NIS</th>
                                        <td>{{ $siswa->nis }}</td>
                                    </tr>

                                    <tr>
                                        <th>Nama Lengkap</th>
                                        <td>{{ $siswa->nama_siswa }}</td>
                                    </tr>

                                    <tr>
                                        <th>Jenis Kelamin</th>

                                        <td>
                                            {{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Kelas</th>

                                        <td>
                                            {{ $siswa->kelas?->nama_kelas ?? '-' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Alamat</th>
                                        <td>{{ $siswa->alamat ?? '-' }}</td>
                                    </tr>

                                </table>

                            </div>

                        </div>

                    </div>

                    <!-- INFORMASI AKUN PENGGUNA -->

                    <div class="card">

                        <div class="card-header">

                            <h4 class="card-title">
                                Informasi Akun Pengguna
                            </h4>

                        </div>

                        <div class="card-body">

                            @if ($siswa->user)
                                <div class="alert alert-success">

                                    Data siswa sudah terhubung
                                    dengan akun pengguna.

                                </div>

                                <div class="table-responsive">

                                    <table class="table table-bordered">

                                        <tr>
                                            <th width="35%">Nama Akun</th>
                                            <td>{{ $siswa->user->name }}</td>
                                        </tr>

                                        <tr>
                                            <th>Email</th>
                                            <td>{{ $siswa->user->email }}</td>
                                        </tr>

                                        <tr>
                                            <th>Role</th>

                                            <td>

                                                <span class="badge bg-success">
                                                    Siswa
                                                </span>

                                            </td>
                                        </tr>

                                        <tr>
                                            <th>Status Akun</th>

                                            <td>

                                                <span class="badge bg-success">
                                                    Terhubung
                                                </span>

                                            </td>
                                        </tr>

                                    </table>

                                </div>
                            @else
                                <div class="alert alert-warning">

                                    Data siswa ini belum terhubung
                                    dengan akun pengguna.

                                    Silakan hubungkan dengan akun
                                    siswa yang sudah terdaftar.

                                </div>
                            @endif

                            <a href="{{ route('admin.siswa.akun.edit', $siswa) }}" class="btn btn-primary">

                                <i class="bi bi-link-45deg"></i>

                                {{ $siswa->user ? 'Kelola Hubungan Akun' : 'Hubungkan Akun' }}

                            </a>

                        </div>

                    </div>

                    <!-- TOMBOL AKSI -->

                    <div class="mb-4">

                        <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">

                            <i class="bi bi-arrow-left"></i>
                            Kembali

                        </a>

                        <a href="{{ route('admin.siswa.edit', $siswa) }}" class="btn btn-warning">

                            <i class="bi bi-pencil-square"></i>
                            Edit Data Siswa

                        </a>

                    </div>

                </div>

            </div>

        </section>

    </div>

@endsection
