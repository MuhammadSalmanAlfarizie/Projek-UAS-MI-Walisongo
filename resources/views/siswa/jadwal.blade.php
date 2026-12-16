@extends('layout.app')

@section('title', 'Jadwal Pelajaran')

@section('content')

    <div class="page-heading">
        <h3>Jadwal Pelajaran</h3>
        <p class="text-subtitle text-muted">
            Informasi jadwal pelajaran siswa MI Walisongo
        </p>
    </div>

    <div class="page-content">

        @if (!$siswa)

            <div class="alert alert-warning">
                <h5>Data Siswa Belum Terhubung</h5>
                <p class="mb-0">
                    Silakan hubungi administrator sekolah
                    untuk menghubungkan akun Anda.
                </p>
            </div>
        @elseif (!$siswa->kelas)
            <div class="alert alert-warning">
                <h5>Kelas Belum Tersedia</h5>
                <p class="mb-0">
                    Anda belum ditempatkan pada kelas.
                    Silakan hubungi administrator sekolah.
                </p>
            </div>
        @else
            <div class="card">
                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="me-3">
                            <i class="bi bi-calendar-week-fill text-primary" style="font-size: 45px;">
                            </i>
                        </div>

                        <div>
                            <h4 class="mb-1">
                                {{ $siswa->kelas->nama_kelas ?? '-' }}
                            </h4>

                            <p class="text-muted mb-0">
                                Jadwal Pelajaran Mingguan
                            </p>
                        </div>

                    </div>

                </div>
            </div>

            @php
                $daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            @endphp

            @if ($jadwal->isEmpty())

                <div class="alert alert-info">
                    <h5>Jadwal Belum Tersedia</h5>
                    <p class="mb-0">
                        Belum ada jadwal pelajaran untuk kelas Anda.
                    </p>
                </div>
            @else
                @foreach ($daftarHari as $hari)
                    @php
                        $jadwalHari = $jadwal->filter(fn($item) => strtolower($item->hari) === strtolower($hari));
                    @endphp

                    @if ($jadwalHari->isNotEmpty())
                        <div class="card">

                            <div class="card-header">
                                <h4 class="card-title">
                                    <i class="bi bi-calendar-event me-2"></i>
                                    {{ $hari }}
                                </h4>
                            </div>

                            <div class="card-body">

                                <div class="table-responsive">

                                    <table class="table table-striped">

                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Mata Pelajaran</th>
                                                <th>Guru Pengajar</th>
                                                <th>Jam Mulai</th>
                                                <th>Jam Selesai</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            @foreach ($jadwalHari as $item)
                                                <tr>

                                                    <td>
                                                        {{ $loop->iteration }}
                                                    </td>

                                                    <td>
                                                        {{ $item->mata_pelajaran ?? '-' }}
                                                    </td>

                                                    <td>
                                                        {{ $item->guru?->nama_guru ?? '-' }}
                                                    </td>

                                                    <td>
                                                        <span class="badge bg-light-primary">
                                                            {{ substr($item->jam_mulai ?? '-', 0, 5) }}
                                                        </span>
                                                    </td>

                                                    <td>
                                                        <span class="badge bg-light-success">
                                                            {{ substr($item->jam_selesai ?? '-', 0, 5) }}
                                                        </span>
                                                    </td>

                                                </tr>
                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div>
                    @endif
                @endforeach

            @endif

        @endif

    </div>

@endsection
