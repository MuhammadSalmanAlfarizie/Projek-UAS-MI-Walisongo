@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Data Kelas')

@section('content')

    <div class="page-heading">
        <h3>Data Kelas</h3>
        <p class="text-muted">
            Kelola data kelas MI Walisongo
        </p>
    </div>

    <div class="page-content">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">

            <div class="card-header">

                <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-2">

                    <h4 class="card-title mb-0">
                        Daftar Kelas
                    </h4>

                    <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary">

                        <i class="bi bi-plus-lg"></i>
                        Tambah Kelas

                    </a>

                </div>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kelas</th>
                                <th>Tingkat</th>
                                <th>Jumlah Siswa</th>
                                <th>Jumlah Jadwal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($kelas as $item)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $item->nama_kelas }}</td>

                                    <td>{{ $item->tingkat }}</td>

                                    <td>
                                        {{ $item->siswa_count }} Siswa
                                    </td>

                                    <td>
                                        {{ $item->jadwal_pelajaran_count }} Jadwal
                                    </td>

                                    <td>

                                        <div class="d-flex gap-1">

                                            <a href="{{ route('admin.kelas.show', $item) }}" class="btn btn-info btn-sm"
                                                title="Detail">

                                                <i class="bi bi-eye"></i>

                                            </a>

                                            <a href="{{ route('admin.kelas.edit', $item) }}" class="btn btn-warning btn-sm"
                                                title="Edit">

                                                <i class="bi bi-pencil"></i>

                                            </a>

                                            <form action="{{ route('admin.kelas.destroy', $item) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">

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
                                    <td colspan="6" class="text-center">

                                        Belum ada data kelas.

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
