@extends('layout.app')

@section('title', 'Hubungkan Akun Siswa')

@section('content')

    <div class="page-heading">
        <h3>Hubungkan Akun Siswa</h3>
        <p class="text-subtitle text-muted">
            Hubungkan akun pengguna dengan identitas akademik.
        </p>
    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">
                    <h4 class="card-title">
                        {{ $siswa->nama_siswa }}
                    </h4>
                </div>

                <div class="card-body">

                    <p>NIS: {{ $siswa->nis }}</p>

                    <p>
                        Kelas:
                        {{ $siswa->kelas?->nama_kelas ?? '-' }}
                    </p>

                    <form method="POST" action="{{ route('admin.siswa.akun.update', $siswa) }}">

                        @csrf
                        @method('PUT')

                        <div class="form-group mb-4">

                            <label for="user_id">
                                Akun Pengguna
                            </label>

                            <select name="user_id" id="user_id"
                                class="form-select
                                @error('user_id') is-invalid @enderror">

                                <option value="">
                                    -- Belum Terhubung --
                                </option>

                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected(old('user_id', $siswa->user_id) == $user->id)>

                                        {{ $user->name }}
                                        ({{ $user->email }})
                                    </option>
                                @endforeach

                            </select>

                            @error('user_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Hanya akun siswa yang belum digunakan
                                atau sedang terhubung yang ditampilkan.
                            </small>

                        </div>

                        <button type="submit" class="btn btn-primary">

                            <i class="bi bi-link-45deg"></i>
                            Simpan Hubungan Akun

                        </button>

                        <a href="{{ route('admin.siswa.show', $siswa) }}" class="btn btn-secondary">

                            Kembali

                        </a>

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
