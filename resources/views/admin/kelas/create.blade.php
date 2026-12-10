@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Tambah Kelas')

@section('content')

    <div class="page-heading">

        <h3>Tambah Kelas</h3>

        <p class="text-muted">
            Tambahkan data kelas baru
        </p>

    </div>

    <div class="card">

        <div class="card-header">
            <h4>Form Tambah Kelas</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.kelas.store') }}" method="POST">

                @csrf

                @include('admin.kelas.form')

            </form>

        </div>

    </div>

@endsection
