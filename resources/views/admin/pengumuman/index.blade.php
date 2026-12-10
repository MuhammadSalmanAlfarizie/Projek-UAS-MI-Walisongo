@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Pengumuman')

@section('content')

    <div class="page-heading">
        <h3>Pengumuman</h3>
        <p class="text-muted">
            Kelola pengumuman MI Walisongo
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
                        Daftar Pengumuman
                    </h4>

                    <a href="{{ route('admin.pengumuman.create') }}" class="btn btn-primary">

                        <i class="bi bi-plus-lg"></i>
                        Tambah Pengumuman

                    </a>

                </div>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Isi Pengumuman</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($pengumuman as $item)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $item->judul }}</td>

                                    <td>
                                        {{ \Illuminate\Support\Str::limit($item->isi, 70) }}
                                    </td>

                                    <td>
                                        {{ $item->created_at->format('d-m-Y') }}
                                    </td>

                                    <td>

                                        <div class="d-flex gap-1">

                                            <a href="{{ route('admin.pengumuman.show', $item) }}"
                                                class="btn btn-info btn-sm" title="Detail">

                                                <i class="bi bi-eye"></i>

                                            </a>

                                            <a href="{{ route('admin.pengumuman.edit', $item) }}"
                                                class="btn btn-warning btn-sm" title="Edit">

                                                <i class="bi bi-pencil"></i>

                                            </a>

                                            <form action="{{ route('admin.pengumuman.destroy', $item) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">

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
                                    <td colspan="5" class="text-center">

                                        Belum ada pengumuman.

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
