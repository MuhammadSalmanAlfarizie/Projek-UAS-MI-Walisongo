<div id="sidebar">

    <div class="sidebar-wrapper active">

        <div class="sidebar-header position-relative">

            <div class="d-flex justify-content-between align-items-center">

                <div class="logo">

                    <a href="{{ route('admin.dashboard') }}" class="text-decoration-none">

                        <h5 class="mb-0">MI Walisongo</h5>

                        <small class="text-muted">
                            Administrator
                        </small>

                    </a>

                </div>

                <div class="theme-toggle d-flex gap-2 align-items-center">

                    <div class="form-check form-switch fs-6">

                        <input class="form-check-input me-0" type="checkbox" id="toggle-dark" style="cursor: pointer;">

                    </div>

                </div>

                <div class="sidebar-toggler x">

                    <a href="#" class="sidebar-hide d-xl-none d-block">

                        <i class="bi bi-x bi-middle"></i>

                    </a>

                </div>

            </div>

        </div>

        <div class="sidebar-menu">

            <ul class="menu">

                <li class="sidebar-title">
                    Menu Utama
                </li>

                {{-- Dashboard --}}

                <li class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link">

                        <i class="bi bi-grid-fill"></i>

                        <span>Dashboard</span>

                    </a>

                </li>

                <li class="sidebar-title">
                    Data Akademik
                </li>

                {{-- Data Siswa --}}

                <li class="sidebar-item {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">

                    <a href="{{ route('admin.siswa.index') }}" class="sidebar-link">

                        <i class="bi bi-people-fill"></i>

                        <span>Data Siswa</span>

                    </a>

                </li>

                {{-- Data Guru --}}

                <li class="sidebar-item {{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">

                    <a href="{{ route('admin.guru.index') }}" class="sidebar-link">

                        <i class="bi bi-person-badge-fill"></i>

                        <span>Data Guru</span>

                    </a>

                </li>

                {{-- Data Kelas --}}

                <li class="sidebar-item {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">

                    <a href="{{ route('admin.kelas.index') }}" class="sidebar-link">

                        <i class="bi bi-door-open-fill"></i>

                        <span>Data Kelas</span>

                    </a>

                </li>

                {{-- Jadwal Pelajaran --}}

                <li class="sidebar-item {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">

                    <a href="{{ route('admin.jadwal.index') }}" class="sidebar-link">

                        <i class="bi bi-calendar-week-fill"></i>

                        <span>Jadwal Pelajaran</span>

                    </a>

                </li>

                {{-- Pengumuman --}}

                <li class="sidebar-item {{ request()->routeIs('admin.pengumuman.*') ? 'active' : '' }}">

                    <a href="{{ route('admin.pengumuman.index') }}" class="sidebar-link">

                        <i class="bi bi-megaphone-fill"></i>

                        <span>Pengumuman</span>

                    </a>

                </li>

                <li class="sidebar-title">
                    Manajemen Pengguna
                </li>

                {{-- Data Pengguna --}}

                <li class="sidebar-item
    {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">

                    <a href="{{ route('admin.pengguna.index') }}" class="sidebar-link">

                        <i class="bi bi-person-lines-fill"></i>

                        <span>Data Pengguna</span>

                    </a>

                </li>

                <li class="sidebar-title">
                    Pengaturan Akun
                </li>

                {{-- Profil --}}

                <li class="sidebar-item
    {{ request()->routeIs('profile.*') ? 'active' : '' }}">

                    <a href="{{ route('profile.edit') }}" class="sidebar-link">

                        <i class="bi bi-person-circle"></i>

                        <span>Profil Saya</span>

                    </a>

                </li>

                {{-- Logout --}}

                <li class="sidebar-item">

                    <form action="{{ route('logout') }}" method="POST">

                        @csrf

                        <button type="submit" class="sidebar-link border-0 bg-transparent w-100 text-start">

                            <i class="bi bi-box-arrow-right"></i>

                            <span>Logout</span>

                        </button>

                    </form>

                </li>

            </ul>

        </div>

    </div>

</div>
