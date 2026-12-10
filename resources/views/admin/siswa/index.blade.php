@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Data Siswa')

@section('content')

    <div class="page-heading">
        <h3>Data Siswa</h3>
        <p class="text-muted">Kelola data siswa MI Walisongo</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">

        <div class="card-header">

            <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-2">

                <h4 class="card-title mb-0">Daftar Siswa</h4>

                <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary">

                    <i class="bi bi-plus-lg"></i>
                    Tambah Siswa

                </a>

            </div>

        </div>

        <div class="card-body">

            <form action="{{ route('admin.siswa.index') }}" method="GET" class="mb-4">

                <div class="input-group">

                    <input type="text" name="search" class="form-control" value="{{ $search }}"
                        placeholder="Cari nama siswa atau NIS...">

                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i>
                        Cari
                    </button>

                    <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">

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
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Jenis Kelamin</th>
                            <th>Kelas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($siswa as $item)
                            <tr>

                                <td>
                                    {{ $siswa->firstItem() + $loop->index }}
                                </td>

                                <td>

                                    @if ($item->foto)
                                        <img src="{{ route('admin.siswa.foto', $item) }}" alt="Foto siswa" width="45"
                                            height="45" class="rounded-circle" style="object-fit: cover;">
                                    @else
                                        <i class="bi bi-person-circle fs-2 text-secondary"></i>
                                    @endif

                                </td>

                                <td>{{ $item->nis }}</td>

                                <td>{{ $item->nama_siswa }}</td>

                                <td>
                                    {{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </td>

                                <td>
                                    {{ $item->kelas?->nama_kelas ?? '-' }}
                                </td>

                                <td>

                                    <div class="d-flex gap-1">

                                        <a href="{{ route('admin.siswa.show', $item) }}" class="btn btn-info btn-sm">

                                            <i class="bi bi-eye"></i>

                                        </a>

                                        <a href="{{ route('admin.siswa.edit', $item) }}" class="btn btn-warning btn-sm">

                                            <i class="bi bi-pencil"></i>

                                        </a>

                                        <form action="{{ route('admin.siswa.destroy', $item) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">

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
                                <td colspan="7" class="text-center">
                                    Data siswa tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-2">

                <small class="text-muted">

                    Menampilkan {{ $siswa->firstItem() ?? 0 }}
                    sampai {{ $siswa->lastItem() ?? 0 }}
                    dari {{ $siswa->total() }} data

                </small>

                {{ $siswa->links() }}

            </div>

        </div>

    </div>

@endsection
