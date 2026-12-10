<div class="mb-3">

    <label for="kelas_id" class="form-label">
        Kelas
    </label>

    <select name="kelas_id" id="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror" required>

        <option value="">Pilih kelas</option>

        @foreach ($kelas as $item)
            <option value="{{ $item->id }}" @selected(old('kelas_id', $jadwal->kelas_id ?? '') == $item->id)>

                {{ $item->nama_kelas }}

            </option>
        @endforeach

    </select>

    @error('kelas_id')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<div class="mb-3">

    <label for="guru_id" class="form-label">
        Guru Pengajar
    </label>

    <select name="guru_id" id="guru_id" class="form-select @error('guru_id') is-invalid @enderror" required>

        <option value="">Pilih guru</option>

        @foreach ($guru as $item)
            <option value="{{ $item->id }}" @selected(old('guru_id', $jadwal->guru_id ?? '') == $item->id)>

                {{ $item->nama_guru }}

            </option>
        @endforeach

    </select>

    @error('guru_id')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<div class="mb-3">

    <label for="mata_pelajaran" class="form-label">
        Mata Pelajaran
    </label>

    <input type="text" name="mata_pelajaran" id="mata_pelajaran"
        class="form-control @error('mata_pelajaran') is-invalid @enderror"
        value="{{ old('mata_pelajaran', $jadwal->mata_pelajaran ?? '') }}" placeholder="Contoh: Matematika" required>

    @error('mata_pelajaran')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<div class="mb-3">

    <label for="hari" class="form-label">
        Hari
    </label>

    <select name="hari" id="hari" class="form-select @error('hari') is-invalid @enderror" required>

        <option value="">Pilih hari</option>

        @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
            <option value="{{ $hari }}" @selected(old('hari', $jadwal->hari ?? '') === $hari)>

                {{ $hari }}

            </option>
        @endforeach

    </select>

    @error('hari')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<div class="row">

    <div class="col-md-6">

        <div class="mb-3">

            <label for="jam_mulai" class="form-label">
                Jam Mulai
            </label>

            <input type="time" name="jam_mulai" id="jam_mulai"
                class="form-control @error('jam_mulai') is-invalid @enderror"
                value="{{ old('jam_mulai', substr($jadwal->jam_mulai ?? '', 0, 5)) }}" required>

            @error('jam_mulai')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>

    <div class="col-md-6">

        <div class="mb-3">

            <label for="jam_selesai" class="form-label">
                Jam Selesai
            </label>

            <input type="time" name="jam_selesai" id="jam_selesai"
                class="form-control @error('jam_selesai') is-invalid @enderror"
                value="{{ old('jam_selesai', substr($jadwal->jam_selesai ?? '', 0, 5)) }}" required>

            @error('jam_selesai')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>

</div>

<div class="d-flex gap-2">

    <button type="submit" class="btn btn-primary">

        <i class="bi bi-save"></i>
        Simpan

    </button>

    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">

        Kembali

    </a>

</div>
