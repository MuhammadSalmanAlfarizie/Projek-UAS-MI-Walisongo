@if (session('status') === 'password-updated')
    <div class="alert alert-success">

        Password berhasil diperbarui.

    </div>
@endif

<form method="POST" action="{{ route('password.update') }}">

    @csrf
    @method('PUT')

    <div class="form-group mb-3">

        <label for="current_password">
            Password Saat Ini
        </label>

        <input type="password" id="current_password" name="current_password"
            class="form-control
                      @error('current_password', 'updatePassword')
                          is-invalid
                      @enderror"
            required autocomplete="current-password">

        @error('current_password', 'updatePassword')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="form-group mb-3">

        <label for="password">
            Password Baru
        </label>

        <input type="password" id="password" name="password"
            class="form-control
                      @error('password', 'updatePassword')
                          is-invalid
                      @enderror"
            required autocomplete="new-password">

        @error('password', 'updatePassword')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="form-group mb-4">

        <label for="password_confirmation">
            Konfirmasi Password Baru
        </label>

        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required
            autocomplete="new-password">

    </div>

    <button type="submit" class="btn btn-primary">

        <i class="bi bi-shield-lock me-1"></i>

        Ubah Password

    </button>

</form>
