@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Detail Kelas')

@section('content')

    <div class="page-heading">

        <h3>Detail Kelas</h3>

        <p class="text-muted">
            Informasi lengkap data kelas
        </p>

    </div>

    <div class="card">

        <div class="card-header">
            <h4>{{ $kelas->nama_kelas }}</h4>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table">

                    <tr>
                        <th>Nama Kelas</th>
                        <td>{{ $kelas->nama_kelas }}</td>
                    </tr>

                    <tr>
                        <th>Tingkat</th>
                        <td>{{ $kelas->tingkat }}</td>
                    </tr>

                    <tr>
                        <th>Jumlah Siswa</th>
                        <td>{{ $kelas->siswa_count }} Siswa</td>
                    </tr>

                    <tr>
                        <th>Jumlah Jadwal</th>
                        <td>
                            {{ $kelas->jadwal_pelajaran_count }}
                            Jadwal
                        </td>
                    </tr>

                </table>

            </div>

            <a href="{{ route('admin.kelas.edit', $kelas) }}" class="btn btn-warning">

                <i class="bi bi-pencil"></i>
                Edit

            </a>

            <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </div>

    {{-- Daftar Siswa dalam Kelas --}}

    <div class="card">

        <div class="card-header">

            <h4>Daftar Siswa</h4>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Jenis Kelamin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($kelas->siswa as $item)
                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $item->nis }}</td>

                                <td>{{ $item->nama_siswa }}</td>

                                <td>
                                    {{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </td>

                                <td>

                                    <a href="{{ route('admin.siswa.show', $item) }}" class="btn btn-info btn-sm">

                                        <i class="bi bi-eye"></i>
                                        Detail

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center">

                                    Belum ada siswa dalam kelas ini.

                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection
