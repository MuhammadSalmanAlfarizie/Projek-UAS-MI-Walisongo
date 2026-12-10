<div class="mb-3">

    <label for="nip" class="form-label">NIP</label>

    <input type="text" name="nip" id="nip" class="form-control @error('nip') is-invalid @enderror"
        value="{{ old('nip', $guru->nip ?? '') }}">

    @error('nip')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label for="nama_guru" class="form-label">
        Nama Guru
    </label>

    <input type="text" name="nama_guru" id="nama_guru" class="form-control @error('nama_guru') is-invalid @enderror"
        value="{{ old('nama_guru', $guru->nama_guru ?? '') }}" required>

    @error('nama_guru')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label for="jenis_kelamin" class="form-label">
        Jenis Kelamin
    </label>

    <select name="jenis_kelamin" id="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror"
        required>

        <option value="">Pilih jenis kelamin</option>

        <option value="L" @selected(old('jenis_kelamin', $guru->jenis_kelamin ?? '') === 'L')>

            Laki-laki

        </option>

        <option value="P" @selected(old('jenis_kelamin', $guru->jenis_kelamin ?? '') === 'P')>

            Perempuan

        </option>

    </select>

    @error('jenis_kelamin')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label for="foto" class="form-label">Foto Guru</label>

    @if (isset($guru) && $guru->foto)
        <div class="mb-3">

            <img src="{{ route('admin.guru.foto', $guru) }}" alt="Foto guru" width="120" height="120"
                class="rounded" style="object-fit: cover;">

        </div>
    @endif

    <input type="file" name="foto" id="foto" accept=".jpg,.jpeg,.png,.webp"
        class="form-control @error('foto') is-invalid @enderror">

    <small class="text-muted">
        Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
        Kosongkan jika tidak ingin mengganti foto.
    </small>

    @error('foto')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="d-flex gap-2">

    <button type="submit" class="btn btn-primary">

        <i class="bi bi-save"></i>
        Simpan

    </button>

    <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">

        Kembali

    </a>

</div>
