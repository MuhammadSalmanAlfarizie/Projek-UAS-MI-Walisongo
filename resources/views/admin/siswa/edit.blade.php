@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Edit Siswa')

@section('content')

    <div class="page-heading">
        <h3>Edit Siswa</h3>
        <p class="text-muted">Perbarui data siswa</p>
    </div>

    <div class="card">

        <div class="card-header">
            <h4>Form Edit Siswa</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.siswa.update', $siswa) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                @include('admin.siswa.form')

            </form>

        </div>

    </div>

@endsection
