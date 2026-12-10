@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Edit Guru')

@section('content')

    <div class="page-heading">
        <h3>Edit Guru</h3>
        <p class="text-muted">Perbarui data guru</p>
    </div>

    <div class="card">

        <div class="card-header">
            <h4>Form Edit Guru</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.guru.update', $guru) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                @include('admin.guru.form')

            </form>

        </div>

    </div>

@endsection
