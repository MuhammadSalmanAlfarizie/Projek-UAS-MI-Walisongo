@extends('layout.app')

@section('title', 'Kelas Saya')

@section('content')

    <div class="page-heading">
        <h3>Kelas Saya</h3>
        <p class="text-subtitle text-muted">
            Informasi kelas siswa MI Walisongo
        </p>
    </div>

    <div class="page-content">

        @if (!$siswa)
            <div class="alert alert-warning">
                <h5>Data Siswa Belum Terhubung</h5>
                <p class="mb-0">
                    Silakan hubungi administrator sekolah
                    untuk menghubungkan akun Anda.
                </p>
            </div>
        @elseif (!$kelas)
            <div class="alert alert-warning">
                <h5>Kelas Belum Tersedia</h5>
                <p class="mb-0">
                    Anda belum ditempatkan pada kelas.
                    Silakan hubungi administrator sekolah.
                </p>
            </div>
        @else
            <div class="row">

                <div class="col-12 col-md-4">
                    <div class="card">
                        <div class="card-body text-center">

                            <i class="bi bi-door-open-fill text-primary" style="font-size: 80px;">
                            </i>

                            <h3 class="mt-3">
                                {{ $kelas->nama_kelas ?? '-' }}
                            </h3>

                            <p class="text-muted mb-0">
                                Kelas Saya
                            </p>

                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-8">
                    <div class="card">

                        <div class="card-header">
                            <h4 class="card-title">
                                Informasi Kelas
                            </h4>
                        </div>

                        <div class="card-body">

                            <div class="table-responsive">
                                <table class="table table-borderless">

                                    <tr>
                                        <th>Nama Siswa</th>
                                        <td>
                                            {{ $siswa->nama_siswa }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>NIS</th>
                                        <td>
                                            {{ $siswa->nis ?? '-' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Nama Kelas</th>
                                        <td>
                                            {{ $kelas->nama_kelas ?? '-' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Tingkat</th>
                                        <td>
                                            {{ $kelas->tingkat ?? '-' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Wali Kelas</th>
                                        <td>
                                            {{ $kelas->waliKelas?->nama_guru ?? '-' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Tahun Ajaran</th>
                                        <td>
                                            {{ $kelas->tahunAjaran?->tahun_ajaran ?? '-' }}
                                        </td>
                                    </tr>

                                </table>
                            </div>

                            <a href="{{ route('siswa.jadwal') }}" class="btn btn-primary">

                                <i class="bi bi-calendar-week"></i>
                                Lihat Jadwal Pelajaran

                            </a>

                        </div>
                    </div>
                </div>

            </div>
        @endif

    </div>

@endsection
