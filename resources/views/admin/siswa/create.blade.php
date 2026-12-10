@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Tambah Siswa')

@section('content')

    <div class="page-heading">
        <h3>Tambah Siswa</h3>
        <p class="text-muted">Tambahkan data siswa baru</p>
    </div>

    <div class="card">

        <div class="card-header">
            <h4>Form Tambah Siswa</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.siswa.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                @include('admin.siswa.form')

            </form>

        </div>

    </div>

@endsection
