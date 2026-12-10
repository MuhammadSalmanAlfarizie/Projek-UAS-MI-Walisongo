@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Tambah Jadwal')

@section('content')

    <div class="page-heading">

        <h3>Tambah Jadwal Pelajaran</h3>

        <p class="text-muted">
            Tambahkan jadwal pelajaran baru
        </p>

    </div>

    <div class="card">

        <div class="card-header">
            <h4>Form Tambah Jadwal</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.jadwal.store') }}" method="POST">

                @csrf

                @include('admin.jadwal.form')

            </form>

        </div>

    </div>

@endsection
