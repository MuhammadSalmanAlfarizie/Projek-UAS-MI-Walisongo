@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Tambah Pengumuman')

@section('content')

    <div class="page-heading">

        <h3>Tambah Pengumuman</h3>

        <p class="text-muted">
            Buat pengumuman baru untuk siswa
        </p>

    </div>

    <div class="card">

        <div class="card-header">
            <h4>Form Tambah Pengumuman</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.pengumuman.store') }}" method="POST">

                @csrf

                @include('admin.pengumuman.form')

            </form>

        </div>

    </div>

@endsection
