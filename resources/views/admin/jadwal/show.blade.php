@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Detail Jadwal')

@section('content')

    <div class="page-heading">

        <h3>Detail Jadwal Pelajaran</h3>

        <p class="text-muted">
            Informasi lengkap jadwal pelajaran
        </p>

    </div>

    <div class="card">

        <div class="card-header">
            <h4>{{ $jadwal->mata_pelajaran }}</h4>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table">

                    <tr>
                        <th>Mata Pelajaran</th>
                        <td>{{ $jadwal->mata_pelajaran }}</td>
                    </tr>

                    <tr>
                        <th>Kelas</th>
                        <td>
                            {{ $jadwal->kelas?->nama_kelas ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Guru Pengajar</th>
                        <td>
                            {{ $jadwal->guru?->nama_guru ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Hari</th>
                        <td>{{ $jadwal->hari }}</td>
                    </tr>

                    <tr>
                        <th>Jam Mulai</th>
                        <td>
                            {{ substr($jadwal->jam_mulai, 0, 5) }}
                        </td>
                    </tr>

                    <tr>
                        <th>Jam Selesai</th>
                        <td>
                            {{ substr($jadwal->jam_selesai, 0, 5) }}
                        </td>
                    </tr>

                </table>

            </div>

            <a href="{{ route('admin.jadwal.edit', $jadwal) }}" class="btn btn-warning">

                <i class="bi bi-pencil"></i>
                Edit

            </a>

            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </div>

@endsection
