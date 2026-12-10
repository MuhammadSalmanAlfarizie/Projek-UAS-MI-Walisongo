@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Detail Guru')

@section('content')

    <div class="page-heading">
        <h3>Detail Guru</h3>
        <p class="text-muted">Informasi lengkap guru</p>
    </div>

    <div class="card">

        <div class="card-body">

            <div class="text-center mb-4">

                @if ($guru->foto)
                    <img src="{{ route('admin.guru.foto', $guru) }}" alt="Foto guru" width="150" height="150"
                        class="rounded-circle mb-3" style="object-fit: cover;">
                @else
                    <i class="bi bi-person-circle text-secondary" style="font-size: 100px;"></i>
                @endif

                <h4>{{ $guru->nama_guru }}</h4>

                <p class="text-muted">{{ $guru->nip ?? '-' }}</p>

            </div>

            <div class="table-responsive">

                <table class="table">

                    <tr>
                        <th>NIP</th>
                        <td>{{ $guru->nip ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Nama Guru</th>
                        <td>{{ $guru->nama_guru }}</td>
                    </tr>

                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>
                            {{ $guru->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Jumlah Jadwal Mengajar</th>
                        <td>{{ $guru->jadwal_pelajaran_count }}</td>
                    </tr>

                </table>

            </div>

            <a href="{{ route('admin.guru.edit', $guru) }}" class="btn btn-warning">

                <i class="bi bi-pencil"></i>
                Edit

            </a>

            <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </div>

@endsection
