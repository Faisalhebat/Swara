<footer class="bg-white border-top mt-auto" style="border-color: var(--swara-border) !important;">
    <div class="container-xl py-4">
        <div class="row g-3 align-items-center justify-content-between">
            <div class="col-12 col-md-4">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <div class="brand-badge" style="width: 30px; height: 30px; border-radius: 8px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <rect x="4" y="10" width="3" height="10" rx="1.5" fill="currentColor"/>
                            <rect x="10.5" y="4" width="3" height="16" rx="1.5" fill="currentColor"/>
                            <rect x="17" y="7" width="3" height="13" rx="1.5" fill="currentColor"/>
                        </svg>
                    </div>
                    <span class="fw-bold text-dark fs-4">Swara</span>
                </div>
                <p class="text-secondary small mb-0">Website Pengelolaan Seni Budaya Angklung.</p>
            </div>

            <div class="col-12 col-md-8">
                <div class="d-flex flex-wrap gap-3 justify-content-md-end small">
                    <a href="{{ route('dashboard') }}" class="text-secondary text-decoration-none">Beranda</a>
                    <a href="{{ route('anggota.practice-sessions.index') }}" class="text-secondary text-decoration-none">Jadwal Latihan</a>
                    <a href="{{ route('anggota.attendances.index') }}" class="text-secondary text-decoration-none">Absensi Saya</a>
                    <a href="{{ route('anggota.skill-assessments.index') }}" class="text-secondary text-decoration-none">Evaluasi Saya</a>
                    <a href="{{ route('anggota.songs.index') }}" class="text-secondary text-decoration-none">Perpustakaan Lagu</a>
                    <a href="{{ route('anggota.performances.index') }}" class="text-secondary text-decoration-none">Pertunjukan</a>
                    <a href="{{ route('anggota.galleries.index') }}" class="text-secondary text-decoration-none">Galeri Dokumentasi</a>
                </div>
            </div>
        </div>

        <div class="border-top mt-3 pt-3 d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 text-secondary small" style="border-color: var(--swara-border) !important;">
            <div>&copy; {{ date('Y') }} Swara. Seluruh hak cipta dilindungi.</div>
            <div>Seni Budaya Angklung Sekolah</div>
        </div>
    </div>
</footer>
