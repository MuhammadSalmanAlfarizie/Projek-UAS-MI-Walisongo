@extends('layout.app', [
    'sidebar' => 'layout.sidebar-admin',
])

@section('title', 'Edit Pengumuman')

@section('content')

    <div class="page-heading">

        <h3>Edit Pengumuman</h3>

        <p class="text-muted">
            Perbarui informasi pengumuman
        </p>

    </div>

    <div class="card">

        <div class="card-header">
            <h4>Form Edit Pengumuman</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.pengumuman.update', $pengumuman) }}" method="POST">

                @csrf
                @method('PUT')

                @include('admin.pengumuman.form')

            </form>

        </div>

    </div>

@endsection
