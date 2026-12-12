@extends('layout.auth')

@section('title', 'Lupa Password')

@section('content')

    <h1 class="auth-title">Lupa Password</h1>

    <p class="auth-subtitle mb-5">
        Masukkan email akun untuk mendapatkan tautan
        pengaturan ulang password.
    </p>

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">

        @csrf

        <div class="form-group mb-4">

            <label>Alamat Email</label>

            <input type="email" name="email"
                class="form-control form-control-xl
                      @error('email') is-invalid @enderror"
                value="{{ old('email') }}" required autofocus>

            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg">

            Kirim Tautan Reset Password

        </button>

    </form>

    <div class="text-center mt-5">

        <a href="{{ route('login') }}">
            Kembali ke Login
        </a>

    </div>

@endsection
