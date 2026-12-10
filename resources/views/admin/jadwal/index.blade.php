@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Jadwal Pelajaran')

@section('content')

    <div class="page-heading">
        <h3>Jadwal Pelajaran</h3>
        <p class="text-muted">
            Kelola jadwal pelajaran MI Walisongo
        </p>
    </div>

    <div class="page-content">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">

            <div class="card-header">

                <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-2">

                    <h4 class="card-title mb-0">
                        Daftar Jadwal Pelajaran
                    </h4>

                    <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary">

                        <i class="bi bi-plus-lg"></i>
                        Tambah Jadwal

                    </a>

                </div>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kelas</th>
                                <th>Hari</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
                                <th>Jam Mulai</th>
                                <th>Jam Selesai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($jadwal as $item)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $item->kelas?->nama_kelas ?? '-' }}
                                    </td>

                                    <td>{{ $item->hari }}</td>

                                    <td>{{ $item->mata_pelajaran }}</td>

                                    <td>
                                        {{ $item->guru?->nama_guru ?? '-' }}
                                    </td>

                                    <td>
                                        {{ substr($item->jam_mulai, 0, 5) }}
                                    </td>

                                    <td>
                                        {{ substr($item->jam_selesai, 0, 5) }}
                                    </td>

                                    <td>

                                        <div class="d-flex gap-1">

                                            <a href="{{ route('admin.jadwal.show', $item) }}" class="btn btn-info btn-sm"
                                                title="Detail">

                                                <i class="bi bi-eye"></i>

                                            </a>

                                            <a href="{{ route('admin.jadwal.edit', $item) }}"
                                                class="btn btn-warning btn-sm" title="Edit">

                                                <i class="bi bi-pencil"></i>

                                            </a>

                                            <form action="{{ route('admin.jadwal.destroy', $item) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="text-center">

                                        Belum ada jadwal pelajaran.

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

@endsection
