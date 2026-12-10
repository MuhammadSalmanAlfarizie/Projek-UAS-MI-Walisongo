@extends('layout.app', [
    'sidebar' => 'layout.sidebar-siswa',
])

@section('title', 'Dashboard Siswa')

@section('content')

    <div class="page-heading">
        <h3>Dashboard Siswa</h3>
        <p class="text-subtitle text-muted">
            Sistem Informasi Akademik MI Walisongo
        </p>
    </div>

    <div class="page-content">

        {{-- Sambutan Siswa --}}
        <div class="card">
            <div class="card-body">
                <h4>Selamat Datang, Siswa!</h4>
                <p class="mb-0">
                    Selamat datang di Sistem Informasi
                    Akademik MI Walisongo.
                    Lihat informasi akademik dan
                    pengumuman sekolah melalui halaman ini.
                </p>
            </div>
        </div>

        {{-- Informasi Siswa --}}
        <div class="card">
            <div class="card-header">
                <h4>Informasi Siswa</h4>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table">

                        <tr>
                            <th>Nama Siswa</th>
                            <td>-</td>
                        </tr>

                        <tr>
                            <th>NIS</th>
                            <td>-</td>
                        </tr>

                        <tr>
                            <th>Kelas</th>
                            <td>-</td>
                        </tr>

                    </table>
                </div>

            </div>
        </div>

        {{-- Pengumuman Terbaru --}}
        <div class="card">
            <div class="card-header">
                <h4>Pengumuman Terbaru</h4>
            </div>

            <div class="card-body">

                @forelse ($pengumumanTerbaru as $item)
                    <div class="border-bottom pb-3 mb-3">

                        <h6>{{ $item->judul }}</h6>

                        <small class="text-muted">
                            {{ $item->created_at->format('d-m-Y') }}
                        </small>

                        <p class="mt-2 mb-0">
                            {{ $item->isi }}
                        </p>

                    </div>

                @empty

                    <p class="text-muted">
                        Belum ada pengumuman.
                    </p>
                @endforelse

            </div>
        </div>

    </div>

@endsection
