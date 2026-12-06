@extends('layouts.anggota')

@section('title', 'Perpustakaan Lagu')

@section('content')
    <div class="mb-4">
        <h1 class="h2 fw-bold text-dark mb-1">Perpustakaan Lagu</h1>
        <p class="text-secondary mb-0">Pelajari notasi, video panduan, dan dokumen latihan lagu angklung.</p>
    </div>

    <div class="swara-card p-3 mb-4">
        <form action="{{ route('anggota.songs.index') }}" method="GET" class="row g-2 align-items-center" data-loading-label="Mencari...">
            <div class="col-12 col-xl-5">
                <label class="visually-hidden" for="member-song-search">Cari judul lagu</label>
                <div class="input-icon">
                    <span class="input-icon-addon" aria-hidden="true">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input id="member-song-search" type="search" name="search" class="form-control" placeholder="Cari judul lagu..." value="{{ $search }}">
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <label class="visually-hidden" for="member-song-origin">Filter asal lagu</label>
                <select id="member-song-origin" name="origin" class="form-select">
                    <option value="">Semua Asal Lagu</option>
                    @foreach ($origins as $songOrigin)
                        <option value="{{ $songOrigin }}" @selected($origin === $songOrigin)>{{ $songOrigin }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <label class="visually-hidden" for="member-song-difficulty">Filter tingkat kesulitan</label>
                <select id="member-song-difficulty" name="difficulty" class="form-select">
                    <option value="">Semua Kesulitan</option>
                    @foreach ($difficulties as $value => $label)
                        <option value="{{ $value }}" @selected($difficulty === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-xl-1 d-grid">
                <button type="submit" class="btn btn-swara-outline" data-loading-text="Mencari...">Cari</button>
            </div>
        </form>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
        @forelse ($songs as $song)
            <div class="col">
                <article class="swara-card h-100 p-3 d-flex flex-column">
                    <div class="d-flex align-items-start justify-content-between gap-2">
                        <h2 class="h4 fw-semibold text-dark mb-0">{{ $song->title }}</h2>
                        @if ($song->difficulty && isset($difficulties[$song->difficulty]))
                            <span class="badge bg-yellow-lt text-yellow flex-shrink-0">{{ $difficulties[$song->difficulty] }}</span>
                        @endif
                    </div>
                    <p class="text-secondary small mt-2 mb-3">
                        Asal: {{ $song->origin ?: 'Belum dicantumkan' }}
                        <span aria-hidden="true">&middot;</span>
                        {{ $song->materials_count }} materi
                    </p>
                    <div class="d-flex justify-content-end mt-auto pt-3 border-top" style="border-color: var(--swara-border) !important;">
                        <a href="{{ route('anggota.songs.show', $song) }}" class="btn btn-sm btn-swara">Lihat Detail</a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="swara-card p-4 text-center">
                    <h2 class="h4 fw-semibold text-dark">Lagu tidak ditemukan</h2>
                    <p class="text-secondary mb-0">
                        @if ($search !== '' || $origin !== '' || $difficulty !== '')
                            Coba ubah kata pencarian atau filter yang dipilih.
                        @else
                            Belum ada lagu di perpustakaan.
                        @endif
                    </p>
                </div>
            </div>
        @endforelse
    </div>

    @if ($songs->hasPages())
        <div class="mt-4">
            {{ $songs->links('pagination::bootstrap-5') }}
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('form[data-loading-label]').forEach(function (form) {
            form.addEventListener('submit', function () {
                const button = form.querySelector('button[type="submit"]');

                if (button) {
                    button.disabled = true;
                    button.textContent = button.dataset.loadingText || form.dataset.loadingLabel;
                }
            });
        });
    </script>
@endpush
