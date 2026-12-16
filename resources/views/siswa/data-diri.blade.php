@extends('layout.app')

@section('title', 'Data Diri')

@section('content')

    <div class="page-heading">
        <h3>Data Diri</h3>
        <p class="text-subtitle text-muted">
            Informasi biodata siswa MI Walisongo
        </p>
    </div>

    <div class="page-content">

        @if ($siswa)

            <div class="row">

                <div class="col-12 col-md-4">
                    <div class="card">
                        <div class="card-body text-center">

                            @if ($siswa->foto)
                                <img src="{{ route('siswa.foto') }}" alt="Foto Siswa" class="rounded-circle mb-3"
                                    style="width:150px; height:150px; object-fit:cover;">
                            @else
                                <i class="bi bi-person-circle" style="font-size:100px;">
                                </i>
                            @endif

                            <h4>{{ $siswa->nama_siswa }}</h4>

                            <p class="text-muted">
                                NIS: {{ $siswa->nis }}
                            </p>

                            <span class="badge bg-success">
                                {{ $siswa->status ?? '-' }}
                            </span>

                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-8">
                    <div class="card">

                        <div class="card-header">
                            <h4 class="card-title">
                                Informasi Pribadi
                            </h4>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">

                                <table class="table table-borderless">

                                    <tr>
                                        <th>Nama Lengkap</th>
                                        <td>{{ $siswa->nama_siswa }}</td>
                                    </tr>

                                    <tr>
                                        <th>NIS</th>
                                        <td>{{ $siswa->nis ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th>NISN</th>
                                        <td>{{ $siswa->nisn ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Jenis Kelamin</th>
                                        <td>
                                            {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : ($siswa->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Tempat Lahir</th>
                                        <td>{{ $siswa->tempat_lahir ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Tanggal Lahir</th>
                                        <td>
                                            {{ $siswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d-m-Y') : '-' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Kelas</th>
                                        <td>{{ $siswa->kelas?->nama_kelas ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Alamat</th>
                                        <td>{{ $siswa->alamat ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Nama Orang Tua</th>
                                        <td>{{ $siswa->nama_orang_tua ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th>No. HP Orang Tua</th>
                                        <td>{{ $siswa->no_hp_orang_tua ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Status</th>
                                        <td>{{ $siswa->status ?? '-' }}</td>
                                    </tr>

                                </table>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        @else
            <div class="alert alert-warning">
                <h5>Data Siswa Belum Terhubung</h5>
                <p class="mb-0">
                    Akun Anda belum terhubung dengan data siswa.
                    Silakan hubungi administrator sekolah.
                </p>
            </div>

        @endif

    </div>

@endsection
