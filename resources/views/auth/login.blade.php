@extends('layout.auth')

@section('title', 'Login')

@section('content')

    <h1 class="auth-title">Login</h1>

    <p class="auth-subtitle mb-5">
        Masuk ke Sistem Informasi Akademik MI Walisongo.
    </p>

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">

        @csrf

        <div class="form-group position-relative
                has-icon-left mb-4">

            <input type="email" name="email"
                class="form-control form-control-xl
                      @error('email') is-invalid @enderror"
                placeholder="Alamat Email" value="{{ old('email') }}" required autofocus autocomplete="username">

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
                placeholder="Password" required autocomplete="current-password">

            <div class="form-control-icon">
                <i class="bi bi-lock"></i>
            </div>

            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="form-check form-check-lg
                d-flex align-items-center">

            <input class="form-check-input me-2" type="checkbox" name="remember" id="remember">

            <label class="form-check-label" for="remember">

                Ingat saya

            </label>

        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg
                   shadow-lg mt-5">

            Masuk

        </button>

    </form>

    <div class="text-center mt-5">

        <p class="text-gray-600">

            Belum memiliki akun?

            <a href="{{ route('register') }}" class="font-bold">

                Daftar

            </a>

        </p>

        @if (Route::has('password.request'))
            <p>

                <a href="{{ route('password.request') }}" class="font-bold">

                    Lupa password?

                </a>

            </p>
        @endif

    </div>

@endsection
