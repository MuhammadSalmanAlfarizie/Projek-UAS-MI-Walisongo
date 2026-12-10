@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Edit Kelas')

@section('content')

    <div class="page-heading">

        <h3>Edit Kelas</h3>

        <p class="text-muted">
            Perbarui data kelas
        </p>

    </div>

    <div class="card">

        <div class="card-header">
            <h4>Form Edit Kelas</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.kelas.update', $kelas) }}" method="POST">

                @csrf
                @method('PUT')

                @include('admin.kelas.form')

            </form>

        </div>

    </div>

@endsection
