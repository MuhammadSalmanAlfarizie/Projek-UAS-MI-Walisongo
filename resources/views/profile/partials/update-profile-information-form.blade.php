@if (session('status') === 'profile-updated')
    <div class="alert alert-success">

        Informasi profil berhasil diperbarui.

    </div>
@endif

<form method="POST" action="{{ route('profile.update') }}">

    @csrf
    @method('PATCH')

    <div class="form-group mb-3">

        <label for="name">
            Nama Pengguna
        </label>

        <input type="text" id="name" name="name"
            class="form-control
                      @error('name') is-invalid @enderror"
            value="{{ old('name', auth()->user()->name) }}" required>

        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="form-group mb-3">

        <label for="email">
            Alamat Email
        </label>

        <input type="email" id="email" name="email"
            class="form-control
                      @error('email') is-invalid @enderror"
            value="{{ old('email', auth()->user()->email) }}" required>

        @error('email')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="form-group mb-4">

        <label>Role Pengguna</label>

        <input type="text" class="form-control" value="{{ ucfirst(auth()->user()->role) }}" readonly>

        <small class="text-muted">

            Role pengguna tidak dapat diubah melalui profil.

        </small>

    </div>

    <button type="submit" class="btn btn-primary">

        <i class="bi bi-save me-1"></i>

        Simpan Perubahan

    </button>

</form>
