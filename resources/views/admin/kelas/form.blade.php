<div class="mb-3">

    <label for="nama_kelas" class="form-label">
        Nama Kelas
    </label>

    <input type="text" id="nama_kelas" name="nama_kelas" class="form-control @error('nama_kelas') is-invalid @enderror"
        value="{{ old('nama_kelas', $kelas->nama_kelas ?? '') }}" placeholder="Contoh: Kelas 1A" required>

    @error('nama_kelas')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<div class="mb-3">

    <label for="tingkat" class="form-label">
        Tingkat
    </label>

    <select name="tingkat" id="tingkat" class="form-select @error('tingkat') is-invalid @enderror" required>

        <option value="">Pilih tingkat</option>

        @for ($i = 1; $i <= 6; $i++)
            <option value="{{ $i }}" @selected(old('tingkat', $kelas->tingkat ?? '') == $i)>

                Tingkat {{ $i }}

            </option>
        @endfor

    </select>

    @error('tingkat')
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

    <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">

        Kembali

    </a>

</div>
