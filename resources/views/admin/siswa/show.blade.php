@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Detail Siswa')

@section('content')

    <div class="page-heading">
        <h3>Detail Siswa</h3>
        <p class="text-muted">Informasi lengkap siswa</p>
    </div>

    <div class="card">

        <div class="card-body">

            <div class="text-center mb-4">

                @if ($siswa->foto)
                    <img src="{{ route('admin.siswa.foto', $siswa) }}" alt="Foto siswa" width="150" height="150"
                        class="rounded-circle mb-3" style="object-fit: cover;">
                @else
                    <i class="bi bi-person-circle text-secondary" style="font-size: 100px;"></i>
                @endif

                <h4>{{ $siswa->nama_siswa }}</h4>

                <p class="text-muted">{{ $siswa->nis }}</p>

            </div>

            <div class="table-responsive">

                <table class="table">

                    <tr>
                        <th>NIS</th>
                        <td>{{ $siswa->nis }}</td>
                    </tr>

                    <tr>
                        <th>Nama Siswa</th>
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
                        <td>{{ $siswa->kelas?->nama_kelas ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Alamat</th>
                        <td>{{ $siswa->alamat ?? '-' }}</td>
                    </tr>

                </table>

            </div>

            <a href="{{ route('admin.siswa.edit', $siswa) }}" class="btn btn-warning">

                <i class="bi bi-pencil"></i>
                Edit

            </a>

            <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </div>

@endsection
