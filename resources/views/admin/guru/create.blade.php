@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Tambah Guru')

@section('content')

    <div class="page-heading">
        <h3>Tambah Guru</h3>
        <p class="text-muted">Tambahkan data guru baru</p>
    </div>

    <div class="card">

        <div class="card-header">
            <h4>Form Tambah Guru</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.guru.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                @include('admin.guru.form')

            </form>

        </div>

    </div>

@endsection
