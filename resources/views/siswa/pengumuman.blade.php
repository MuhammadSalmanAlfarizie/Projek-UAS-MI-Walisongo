@extends('layout.app')

@section('title', 'Pengumuman')

@section('content')

    <div class="page-heading">
        <h3>Pengumuman</h3>
        <p class="text-subtitle text-muted">
            Informasi dan pengumuman terbaru MI Walisongo
        </p>
    </div>

    <div class="page-content">

        <div class="card">
            <div class="card-body">

                <div class="d-flex align-items-center">

                    <div class="me-3">
                        <i class="bi bi-megaphone-fill text-primary" style="font-size: 45px;">
                        </i>
                    </div>

                    <div>
                        <h4 class="mb-1">
                            Pengumuman Sekolah
                        </h4>

                        <p class="text-muted mb-0">
                            Informasi resmi dari MI Walisongo
                        </p>
                    </div>

                </div>

            </div>
        </div>

        @forelse ($pengumuman as $item)
            <div class="card">

                <div class="card-header">

                    <div class="d-flex justify-content-between
                    align-items-center flex-wrap">

                        <h4 class="card-title mb-0">
                            <i class="bi bi-megaphone me-2 text-primary"></i>

                            {{ $item->judul ?? 'Pengumuman' }}
                        </h4>

                        <span class="badge bg-light-primary">

                            <i class="bi bi-calendar-event me-1"></i>

                            {{ $item->created_at?->format('d-m-Y') ?? '-' }}

                        </span>

                    </div>

                </div>

                <div class="card-body">

                    <div style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $item->isi ?? '-' }}</div>

                    <hr>

                    <div class="text-muted">

                        <i class="bi bi-person-circle me-1"></i>

                        Administrator MI Walisongo

                    </div>

                </div>

            </div>

        @empty

            <div class="card">

                <div class="card-body text-center py-5">

                    <i class="bi bi-megaphone text-muted" style="font-size: 70px;">
                    </i>

                    <h4 class="mt-3">
                        Belum Ada Pengumuman
                    </h4>

                    <p class="text-muted mb-0">
                        Saat ini belum ada pengumuman dari sekolah.
                        Silakan periksa kembali secara berkala.
                    </p>

                </div>

            </div>
        @endforelse

        @if ($pengumuman->hasPages())
            <div class="d-flex justify-content-center">

                {{ $pengumuman->links('pagination::bootstrap-5') }}

            </div>
        @endif

    </div>

@endsection
