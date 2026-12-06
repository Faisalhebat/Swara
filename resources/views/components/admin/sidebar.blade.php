<aside class="swara-sidebar" id="swaraSidebar">
    <div>
        <div class="swara-sidebar-header d-flex align-items-center justify-content-between px-3 py-3 border-bottom" style="border-color: var(--swara-border) !important;">
            <div class="d-flex align-items-center gap-2">
                <div class="brand-badge">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect x="4" y="10" width="3" height="10" rx="1.5" fill="currentColor"/>
                        <rect x="10.5" y="4" width="3" height="16" rx="1.5" fill="currentColor"/>
                        <rect x="17" y="7" width="3" height="13" rx="1.5" fill="currentColor"/>
                    </svg>
                </div>
                <div class="swara-brand-text">
                    <div class="fw-bold text-dark lh-sm">Swara</div>
                    <div class="text-secondary" style="font-size: 0.75rem;">Panel Pengelola</div>
                </div>
            </div>
            <button type="button" class="btn-sidebar-toggle d-none d-lg-inline-flex" id="toggleSidebar" title="Perkecil / Perbesar Sidebar" aria-label="Perkecil atau perbesar sidebar">
                <i class="fa-solid fa-angles-left"></i>
            </button>
            <button type="button" class="btn btn-sm btn-icon d-lg-none" id="closeSidebar" aria-label="Tutup menu">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <nav class="swara-nav p-3">
            <a href="{{ route('dashboard') }}" class="swara-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard" data-bs-toggle="tooltip" data-bs-placement="right">
                <i class="fa-solid fa-table-cells-large fa-fw"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.members.index') }}" class="swara-nav-link {{ request()->routeIs('admin.members.*') ? 'active' : '' }}" title="Data Anggota" data-bs-toggle="tooltip" data-bs-placement="right">
                <i class="fa-solid fa-users fa-fw"></i>
                <span>Data Anggota</span>
            </a>
            <a href="{{ route('admin.practice-sessions.index') }}" class="swara-nav-link {{ request()->routeIs('admin.practice-sessions.*') ? 'active' : '' }}" title="Jadwal Latihan" data-bs-toggle="tooltip" data-bs-placement="right">
                <i class="fa-regular fa-calendar fa-fw"></i>
                <span>Jadwal Latihan</span>
            </a>
            <a href="{{ route('admin.attendances.index') }}" class="swara-nav-link {{ request()->routeIs('admin.attendances.*') ? 'active' : '' }}" title="Absensi Latihan" data-bs-toggle="tooltip" data-bs-placement="right">
                <i class="fa-solid fa-clipboard-check fa-fw"></i>
                <span>Absensi Latihan</span>
            </a>
            <a href="{{ route('admin.songs.index') }}" class="swara-nav-link {{ request()->routeIs('admin.songs.*') ? 'active' : '' }}" title="Perpustakaan Lagu" data-bs-toggle="tooltip" data-bs-placement="right">
                <i class="fa-solid fa-music fa-fw"></i>
                <span>Perpustakaan Lagu</span>
            </a>
            @if (in_array(auth()->user()->role, ['admin', 'pembina'], true))
                <a href="{{ route('admin.skill-assessments.index') }}" class="swara-nav-link {{ request()->routeIs('admin.skill-assessments.*') ? 'active' : '' }}" title="Evaluasi Kemampuan" data-bs-toggle="tooltip" data-bs-placement="right">
                    <i class="fa-solid fa-award fa-fw"></i>
                    <span>Evaluasi Kemampuan</span>
                </a>
            @endif
            <a href="{{ route('admin.performances.index') }}" class="swara-nav-link {{ request()->routeIs('admin.performances.*') ? 'active' : '' }}" title="Pertunjukan" data-bs-toggle="tooltip" data-bs-placement="right">
                <i class="fa-solid fa-wand-magic-sparkles fa-fw"></i>
                <span>Pertunjukan</span>
            </a>
            <a href="{{ route('admin.galleries.index') }}" class="swara-nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}" title="Galeri Dokumentasi" data-bs-toggle="tooltip" data-bs-placement="right">
                <i class="fa-regular fa-images fa-fw"></i>
                <span>Galeri Dokumentasi</span>
            </a>
        </nav>
    </div>

    <div class="p-3 border-top" style="border-color: var(--swara-border) !important;">
        <div class="swara-sidebar-footer d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2 text-truncate" title="{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})">
                <span class="avatar avatar-sm rounded-circle text-white flex-shrink-0" style="background-color: var(--swara-brown);">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
                <div class="swara-user-info text-truncate">
                    <div class="fw-semibold text-dark small text-truncate">{{ auth()->user()->name }}</div>
                    <div class="text-secondary text-capitalize" style="font-size: 0.75rem;">{{ auth()->user()->role }} Angklung</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-icon btn-ghost-secondary" title="Keluar" aria-label="Keluar">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </div>
</aside>
