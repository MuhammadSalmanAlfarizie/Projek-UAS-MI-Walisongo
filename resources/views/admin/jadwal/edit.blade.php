@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Edit Jadwal')

@section('content')

    <div class="page-heading">

        <h3>Edit Jadwal Pelajaran</h3>

        <p class="text-muted">
            Perbarui jadwal pelajaran
        </p>

    </div>

    <div class="card">

        <div class="card-header">
            <h4>Form Edit Jadwal</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.jadwal.update', $jadwal) }}" method="POST">

                @csrf
                @method('PUT')

                @include('admin.jadwal.form')

            </form>

        </div>

    </div>

@endsection
