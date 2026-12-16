<div id="sidebar">
    <div class="sidebar-wrapper active">

        <div class="sidebar-header position-relative">
            <div class="d-flex justify-content-between align-items-center">

                <div class="logo">
                    <a href="{{ route('siswa.dashboard') }}">
                        <h5 class="mb-0">MI Walisongo</h5>
                    </a>
                </div>

                <div class="theme-toggle d-flex align-items-center">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input me-0" type="checkbox" id="toggle-dark" aria-label="Dark mode">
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

                <li class="sidebar-title">Menu Siswa</li>

                <li class="sidebar-item {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('siswa.dashboard') }}" class="sidebar-link">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-title">Akademik</li>

                <li class="sidebar-item {{ request()->routeIs('siswa.data-diri') ? 'active' : '' }}">
                    <a href="{{ route('siswa.data-diri') }}" class="sidebar-link">
                        <i class="bi bi-person-badge-fill"></i>
                        <span>Data Diri</span>
                    </a>
                </li>

                <li class="sidebar-item {{ request()->routeIs('siswa.kelas') ? 'active' : '' }}">
                    <a href="{{ route('siswa.kelas') }}" class="sidebar-link">
                        <i class="bi bi-door-open-fill"></i>
                        <span>Kelas Saya</span>
                    </a>
                </li>

                <li class="sidebar-item {{ request()->routeIs('siswa.jadwal') ? 'active' : '' }}">
                    <a href="{{ route('siswa.jadwal') }}" class="sidebar-link">
                        <i class="bi bi-calendar-week-fill"></i>
                        <span>Jadwal Pelajaran</span>
                    </a>
                </li>

                <li class="sidebar-item {{ request()->routeIs('siswa.pengumuman') ? 'active' : '' }}">
                    <a href="{{ route('siswa.pengumuman') }}" class="sidebar-link">
                        <i class="bi bi-megaphone-fill"></i>
                        <span>Pengumuman</span>
                    </a>
                </li>

                <li class="sidebar-title">Pengaturan</li>

                <li class="sidebar-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <a href="{{ route('profile.edit') }}" class="sidebar-link">
                        <i class="bi bi-person-circle"></i>
                        <span>Profil Saya</span>
                    </a>
                </li>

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
