@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Data Guru')

@section('content')

    <div class="page-heading">
        <h3>Data Guru</h3>
        <p class="text-muted">Kelola data guru MI Walisongo</p>
    </div>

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

                <h4 class="card-title mb-0">Daftar Guru</h4>

                <a href="{{ route('admin.guru.create') }}" class="btn btn-primary">

                    <i class="bi bi-plus-lg"></i>
                    Tambah Guru

                </a>

            </div>

        </div>

        <div class="card-body">

            <form action="{{ route('admin.guru.index') }}" method="GET" class="mb-4">

                <div class="input-group">

                    <input type="text" name="search" class="form-control" value="{{ $search }}"
                        placeholder="Cari nama guru atau NIP...">

                    <button class="btn btn-primary" type="submit">

                        <i class="bi bi-search"></i>
                        Cari

                    </button>

                    <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">

                        Reset

                    </a>

                </div>

            </form>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>NIP</th>
                            <th>Nama Guru</th>
                            <th>Jenis Kelamin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($guru as $item)
                            <tr>

                                <td>
                                    {{ $guru->firstItem() + $loop->index }}
                                </td>

                                <td>

                                    @if ($item->foto)
                                        <img src="{{ route('admin.guru.foto', $item) }}" alt="Foto guru" width="45"
                                            height="45" class="rounded-circle" style="object-fit: cover;">
                                    @else
                                        <i class="bi bi-person-circle fs-2 text-secondary"></i>
                                    @endif

                                </td>

                                <td>{{ $item->nip ?? '-' }}</td>

                                <td>{{ $item->nama_guru }}</td>

                                <td>
                                    {{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </td>

                                <td>

                                    <div class="d-flex gap-1">

                                        <a href="{{ route('admin.guru.show', $item) }}" class="btn btn-info btn-sm">

                                            <i class="bi bi-eye"></i>

                                        </a>

                                        <a href="{{ route('admin.guru.edit', $item) }}" class="btn btn-warning btn-sm">

                                            <i class="bi bi-pencil"></i>

                                        </a>

                                        <form action="{{ route('admin.guru.destroy', $item) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus guru ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center">
                                    Data guru tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-2">

                <small class="text-muted">

                    Menampilkan {{ $guru->firstItem() ?? 0 }}
                    sampai {{ $guru->lastItem() ?? 0 }}
                    dari {{ $guru->total() }} data

                </small>

                {{ $guru->links() }}

            </div>

        </div>

    </div>

@endsection
