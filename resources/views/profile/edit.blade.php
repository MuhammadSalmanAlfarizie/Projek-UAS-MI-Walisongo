@extends('layout.app', [
    'sidebar' => auth()->user()->isAdmin() ? 'layout.sidebar-admin' : 'layout.sidebar-siswa',
])

@section('title', 'Profil Saya')

@section('content')

    <div class="page-heading">

        <h3>Profil Saya</h3>

        <p class="text-subtitle text-muted">
            Kelola informasi dan keamanan akun Anda.
        </p>

    </div>

    <div class="page-content">

        <div class="row">

            <!-- IDENTITAS AKUN -->

            <div class="col-12 col-lg-4">

                <div class="card">

                    <div class="card-body text-center">

                        <i class="bi bi-person-circle text-primary" style="font-size: 90px;"></i>

                        <h4 class="mt-3">
                            {{ auth()->user()->name }}
                        </h4>

                        <p class="text-muted">
                            {{ auth()->user()->email }}
                        </p>

                        @if (auth()->user()->isAdmin())
                            <span class="badge bg-primary">
                                Administrator
                            </span>
                        @else
                            <span class="badge bg-success">
                                Siswa
                            </span>
                        @endif

                        <hr>

                        <p class="text-muted mb-1">
                            Terdaftar sejak
                        </p>

                        <strong>
                            {{ auth()->user()->created_at->format('d-m-Y') }}
                        </strong>

                    </div>

                </div>

            </div>

            <!-- FORM PROFIL -->

            <div class="col-12 col-lg-8">

                <div class="card">

                    <div class="card-header">

                        <h4 class="card-title">
                            Informasi Profil
                        </h4>

                    </div>

                    <div class="card-body">

                        @include('profile.partials.update-profile-information-form')

                    </div>

                </div>

                <div class="card">

                    <div class="card-header">

                        <h4 class="card-title">
                            Ubah Password
                        </h4>

                    </div>

                    <div class="card-body">

                        @include('profile.partials.update-password-form')

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
