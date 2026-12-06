<header class="swara-navbar sticky-top">
    <div class="container-xl py-2">
        <div class="d-flex align-items-center justify-content-between gap-3">
            <!-- Kiri: Brand & Menu Desktop -->
            <div class="d-flex align-items-center gap-3 gap-lg-4">
                <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                    <div class="brand-badge">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <rect x="4" y="10" width="3" height="10" rx="1.5" fill="currentColor"/>
                            <rect x="10.5" y="4" width="3" height="16" rx="1.5" fill="currentColor"/>
                            <rect x="17" y="7" width="3" height="13" rx="1.5" fill="currentColor"/>
                        </svg>
                    </div>
                    <div>
                        <span class="fw-bold text-dark fs-3 lh-1 d-block">Swara</span>
                        <span class="text-secondary d-none d-sm-block" style="font-size: 0.7rem;">Seni Budaya Angklung</span>
                    </div>
                </a>

                <nav class="d-none d-lg-flex align-items-center gap-1">
                    <a href="{{ route('dashboard') }}" class="swara-top-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Beranda</a>
                    <a href="{{ route('anggota.practice-sessions.index') }}" class="swara-top-link {{ request()->routeIs('anggota.practice-sessions.*') ? 'active' : '' }}">Jadwal Latihan</a>
                    <a href="{{ route('anggota.attendances.index') }}" class="swara-top-link {{ request()->routeIs('anggota.attendances.*') ? 'active' : '' }}">Absensi Saya</a>
                    <a href="{{ route('anggota.songs.index') }}" class="swara-top-link {{ request()->routeIs('anggota.songs.*') ? 'active' : '' }}">Perpustakaan Lagu</a>
                    <a href="{{ route('anggota.skill-assessments.index') }}" class="swara-top-link {{ request()->routeIs('anggota.skill-assessments.*') ? 'active' : '' }}">Evaluasi Saya</a>
                    <a href="{{ route('anggota.performances.index') }}" class="swara-top-link {{ request()->routeIs('anggota.performances.*') ? 'active' : '' }}">Pertunjukan</a>
                    <a href="{{ route('anggota.galleries.index') }}" class="swara-top-link {{ request()->routeIs('anggota.galleries.*') ? 'active' : '' }}">Galeri</a>
                </nav>
            </div>

            <!-- Kanan: Profil, Logout & Hamburger Mobile -->
            <div class="d-flex align-items-center gap-2">
                <div class="d-flex align-items-center gap-2 px-2 py-1 rounded-3" style="background-color: var(--swara-cream-soft); border: 1px solid var(--swara-border);">
                    <span class="avatar avatar-sm rounded-circle text-white" style="background-color: var(--swara-brown);">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <div class="d-none d-sm-block text-start pe-1">
                        <div class="fw-semibold text-dark small lh-sm">{{ auth()->user()->name }}</div>
                        <div class="text-secondary" style="font-size: 0.72rem;">
                            {{ auth()->user()->member?->group?->name ?? 'Anggota Angklung' }}
                        </div>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-swara-outline" title="Keluar" aria-label="Keluar">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span class="d-none d-md-inline">Keluar</span>
                    </button>
                </form>

                <button
                    type="button"
                    class="btn btn-sm btn-swara-outline d-lg-none"
                    data-bs-toggle="collapse"
                    data-bs-target="#memberMobileNav"
                    aria-controls="memberMobileNav"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi"
                >
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Menu Mobile -->
        <div class="collapse d-lg-none mt-2 pt-2 border-top" id="memberMobileNav" style="border-color: var(--swara-border) !important;">
            <nav class="d-flex flex-column gap-1">
                <a href="{{ route('dashboard') }}" class="swara-top-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('anggota.practice-sessions.index') }}" class="swara-top-link {{ request()->routeIs('anggota.practice-sessions.*') ? 'active' : '' }}">Jadwal Latihan</a>
                <a href="{{ route('anggota.attendances.index') }}" class="swara-top-link {{ request()->routeIs('anggota.attendances.*') ? 'active' : '' }}">Absensi Saya</a>
                <a href="{{ route('anggota.skill-assessments.index') }}" class="swara-top-link {{ request()->routeIs('anggota.skill-assessments.*') ? 'active' : '' }}">Evaluasi Saya</a>
                <a href="{{ route('anggota.songs.index') }}" class="swara-top-link {{ request()->routeIs('anggota.songs.*') ? 'active' : '' }}">Perpustakaan Lagu</a>
                <a href="{{ route('anggota.performances.index') }}" class="swara-top-link {{ request()->routeIs('anggota.performances.*') ? 'active' : '' }}">Pertunjukan</a>
                <a href="{{ route('anggota.galleries.index') }}" class="swara-top-link {{ request()->routeIs('anggota.galleries.*') ? 'active' : '' }}">Galeri</a>
            </nav>
        </div>
    </div>
</header>
