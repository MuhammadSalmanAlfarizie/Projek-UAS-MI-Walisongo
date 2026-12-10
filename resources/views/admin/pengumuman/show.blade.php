@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Detail Pengumuman')

@section('content')

    <div class="page-heading">

        <h3>Detail Pengumuman</h3>

        <p class="text-muted">
            Informasi lengkap pengumuman
        </p>

    </div>

    <div class="card">

        <div class="card-header">

            <h4>{{ $pengumuman->judul }}</h4>

            <p class="text-muted mb-0">

                <i class="bi bi-calendar-event"></i>

                {{ $pengumuman->created_at->format('d-m-Y H:i') }}

            </p>

        </div>

        <div class="card-body">

            <div style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $pengumuman->isi }}</div>

            <hr>

            <a href="{{ route('admin.pengumuman.edit', $pengumuman) }}" class="btn btn-warning">

                <i class="bi bi-pencil"></i>
                Edit

            </a>

            <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </div>

@endsection
