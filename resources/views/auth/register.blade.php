@extends('layout.auth')

@section('title', 'Register')

@section('content')

    <h1 class="auth-title">Daftar</h1>

    <p class="auth-subtitle mb-5">
        Buat akun siswa MI Walisongo.
    </p>

    <form method="POST" action="{{ route('register') }}">

        @csrf

        <div class="form-group position-relative
                has-icon-left mb-4">

            <input type="text" name="name"
                class="form-control form-control-xl
                      @error('name') is-invalid @enderror"
                placeholder="Nama Lengkap" value="{{ old('name') }}" required autofocus autocomplete="name">

            <div class="form-control-icon">
                <i class="bi bi-person"></i>
            </div>

            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="form-group position-relative
                has-icon-left mb-4">

            <input type="email" name="email"
                class="form-control form-control-xl
                      @error('email') is-invalid @enderror"
                placeholder="Alamat Email" value="{{ old('email') }}" required autocomplete="username">

            <div class="form-control-icon">
                <i class="bi bi-envelope"></i>
            </div>

            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="form-group position-relative
                has-icon-left mb-4">

            <input type="password" name="password"
                class="form-control form-control-xl
                      @error('password') is-invalid @enderror"
                placeholder="Password" required autocomplete="new-password">

            <div class="form-control-icon">
                <i class="bi bi-lock"></i>
            </div>

            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="form-group position-relative
                has-icon-left mb-4">

            <input type="password" name="password_confirmation" class="form-control form-control-xl"
                placeholder="Konfirmasi Password" required autocomplete="new-password">

            <div class="form-control-icon">
                <i class="bi bi-shield-lock"></i>
            </div>

        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg
                   shadow-lg mt-4">

            Daftar

        </button>

    </form>

    <div class="text-center mt-5">

        <p class="text-gray-600">

            Sudah memiliki akun?

            <a href="{{ route('login') }}" class="font-bold">

                Login

            </a>

        </p>

    </div>

@endsection
