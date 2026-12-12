@extends('layout.auth')

@section('title', 'Reset Password')

@section('content')

    <h1 class="auth-title">Reset Password</h1>

    <p class="auth-subtitle mb-5">
        Buat password baru untuk akun Anda.
    </p>

    <form method="POST" action="{{ route('password.store') }}">

        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="form-group mb-4">

            <label>Alamat Email</label>

            <input type="email" name="email"
                class="form-control form-control-xl
                      @error('email') is-invalid @enderror"
                value="{{ old('email', $request->email) }}" required>

            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="form-group mb-4">

            <label>Password Baru</label>

            <input type="password" name="password"
                class="form-control form-control-xl
                      @error('password') is-invalid @enderror" required
                autocomplete="new-password">

            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="form-group mb-4">

            <label>Konfirmasi Password</label>

            <input type="password" name="password_confirmation" class="form-control form-control-xl" required
                autocomplete="new-password">

        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg">

            Reset Password

        </button>

    </form>

@endsection
