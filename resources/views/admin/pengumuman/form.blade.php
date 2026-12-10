<div class="mb-3">

    <label for="judul" class="form-label">
        Judul Pengumuman
    </label>

    <input type="text" name="judul" id="judul" class="form-control @error('judul') is-invalid @enderror"
        value="{{ old('judul', $pengumuman->judul ?? '') }}" placeholder="Masukkan judul pengumuman" maxlength="200"
        required>

    @error('judul')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<div class="mb-3">

    <label for="isi" class="form-label">
        Isi Pengumuman
    </label>

    <textarea name="isi" id="isi" rows="8" class="form-control @error('isi') is-invalid @enderror"
        placeholder="Tuliskan isi pengumuman" required>{{ old('isi', $pengumuman->isi ?? '') }}</textarea>

    @error('isi')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<div class="d-flex gap-2">

    <button type="submit" class="btn btn-primary">

        <i class="bi bi-save"></i>
        Simpan

    </button>

    <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-secondary">

        Kembali

    </a>

</div>
