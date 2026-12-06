@extends('layouts.admin')

@section('title', 'Perpustakaan Lagu')
@section('breadcrumb', 'Perpustakaan Lagu')
@section('page_title', 'Perpustakaan Lagu')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-md-start justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h2 fw-bold text-dark mb-1">Koleksi Lagu &amp; Aransemen</h2>
            <p class="text-secondary mb-0">Daftar lagu daerah dan nasional beserta tingkat kesulitan untuk latihan dan pertunjukan.</p>
        </div>
        @if (in_array(auth()->user()->role, ['admin', 'pembina'], true))
            <a href="{{ route('admin.songs.create') }}" class="btn btn-swara flex-shrink-0">
                <i class="fa-solid fa-plus me-2" aria-hidden="true"></i>Tambah Lagu
            </a>
        @endif
    </div>

    <div class="swara-card p-3 mb-4">
        <form action="{{ route('admin.songs.index') }}" method="GET" class="row g-2 align-items-center" data-loading-label="Mencari...">
            <div class="col-12 col-xl-5">
                <label class="visually-hidden" for="song-search">Cari judul lagu</label>
                <div class="input-icon">
                    <span class="input-icon-addon" aria-hidden="true">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input id="song-search" type="search" name="search" class="form-control" placeholder="Cari judul lagu..." value="{{ $search }}">
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <label class="visually-hidden" for="song-origin">Filter asal lagu</label>
                <select id="song-origin" name="origin" class="form-select">
                    <option value="">Semua Asal Lagu</option>
                    @foreach ($origins as $songOrigin)
                        <option value="{{ $songOrigin }}" @selected($origin === $songOrigin)>{{ $songOrigin }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <label class="visually-hidden" for="song-difficulty">Filter tingkat kesulitan</label>
                <select id="song-difficulty" name="difficulty" class="form-select">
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
                        <h3 class="h4 fw-semibold text-dark mb-0">{{ $song->title }}</h3>
                        @if ($song->difficulty && isset($difficulties[$song->difficulty]))
                            <span class="badge bg-yellow-lt text-yellow flex-shrink-0">{{ $difficulties[$song->difficulty] }}</span>
                        @endif
                    </div>
                    <p class="text-secondary small mt-2 mb-3">
                        Asal: {{ $song->origin ?: 'Belum dicantumkan' }}
                        <span aria-hidden="true">&middot;</span>
                        {{ $song->materials_count }} materi
                    </p>
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-auto pt-3 border-top" style="border-color: var(--swara-border) !important;">
                        <a href="{{ route('admin.songs.show', $song) }}" class="btn btn-sm btn-swara">Lihat Detail</a>
                        @if (in_array(auth()->user()->role, ['admin', 'pembina'], true))
                            <div class="d-flex align-items-center gap-2 ms-auto">
                                <a href="{{ route('admin.songs.edit', $song) }}" class="btn btn-sm btn-swara-edit"><i class="fa-regular fa-pen-to-square"></i>Edit</a>
                                <form action="{{ route('admin.songs.destroy', $song) }}" method="POST" class="m-0" data-confirm="Hapus lagu ini beserta semua materinya?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-swara-delete" data-remove-material><i class="fa-regular fa-trash-can"></i>Hapus</button>
                                </form>
                            </div>
                        @endif
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="swara-card p-4 text-center">
                    <h3 class="h4 fw-semibold text-dark">Lagu tidak ditemukan</h3>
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

        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!window.confirm(form.dataset.confirm)) {
                    event.preventDefault();
                }
            });
        });
    </script>
@endpush
