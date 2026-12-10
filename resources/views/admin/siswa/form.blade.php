<div class="mb-3">

    <label for="nis" class="form-label">NIS</label>

    <input type="text" name="nis" id="nis" class="form-control @error('nis') is-invalid @enderror"
        value="{{ old('nis', $siswa->nis ?? '') }}" required>

    @error('nis')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label for="nama_siswa" class="form-label">
        Nama Siswa
    </label>

    <input type="text" name="nama_siswa" id="nama_siswa"
        class="form-control @error('nama_siswa') is-invalid @enderror"
        value="{{ old('nama_siswa', $siswa->nama_siswa ?? '') }}" required>

    @error('nama_siswa')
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

        <option value="L" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'L')>

            Laki-laki

        </option>

        <option value="P" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'P')>

            Perempuan

        </option>

    </select>

    @error('jenis_kelamin')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label for="kelas_id" class="form-label">Kelas</label>

    <select name="kelas_id" id="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror" required>

        <option value="">Pilih kelas</option>

        @foreach ($kelas as $item)
            <option value="{{ $item->id }}" @selected(old('kelas_id', $siswa->kelas_id ?? '') == $item->id)>

                {{ $item->nama_kelas }}

            </option>
        @endforeach

    </select>

    @error('kelas_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label for="alamat" class="form-label">Alamat</label>

    <textarea name="alamat" id="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>

    @error('alamat')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label for="foto" class="form-label">Foto Siswa</label>

    @if (isset($siswa) && $siswa->foto)
        <div class="mb-3">

            <img src="{{ route('admin.siswa.foto', $siswa) }}" alt="Foto siswa" width="120" height="120"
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

    <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">

        Kembali

    </a>

</div>
