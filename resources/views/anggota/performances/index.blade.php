@extends('layouts.anggota')

@section('title', 'Pertunjukan Angklung')

@section('content')
    <div class="mb-4">
        <h1 class="h2 fw-bold text-dark mb-1">Pertunjukan Angklung</h1>
        <p class="text-secondary mb-0">Informasi jadwal pertunjukan, status keikutsertaan, dan pencapaian tim.</p>
    </div>

    @if ($filterErrors->any())
        <div class="alert alert-danger" role="alert">
            <p class="fw-semibold mb-1">Filter tidak dapat digunakan.</p>
            <ul class="mb-0">
                @foreach ($filterErrors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="swara-card p-3 mb-3">
        <form action="{{ route('anggota.performances.index') }}" method="GET" class="row g-2 align-items-center" data-performance-filter>
            <input type="hidden" name="filter" value="{{ $filter }}">
            <div class="col-12 col-lg-8">
                <label class="visually-hidden" for="member-performance-search">Cari judul pertunjukan atau lokasi</label>
                <div class="input-icon">
                    <span class="input-icon-addon" aria-hidden="true">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input
                        id="member-performance-search"
                        type="search"
                        name="search"
                        class="form-control @if ($filterErrors->has('search')) is-invalid @endif"
                        placeholder="Cari judul pertunjukan atau lokasi..."
                        value="{{ $search }}"
                    >
                </div>
            </div>
            <div class="col-12 col-sm-8 col-lg-3">
                <label class="visually-hidden" for="member-performance-date">Tanggal kegiatan</label>
                <input
                    id="member-performance-date"
                    type="date"
                    name="event_date"
                    class="form-control @if ($filterErrors->has('event_date')) is-invalid @endif"
                    value="{{ $eventDate }}"
                >
            </div>
            <div class="col-12 col-sm-4 col-lg-1 d-grid">
                <button type="submit" class="btn btn-swara-outline" data-loading-text="Memuat...">Cari</button>
            </div>
        </form>

        <nav class="d-flex flex-wrap gap-2 mt-3" aria-label="Filter pertunjukan">
            @foreach (['all' => 'Semua Pertunjukan', 'upcoming' => 'Mendatang', 'completed' => 'Selesai', 'participating' => 'Diikuti Saya'] as $filterValue => $filterLabel)
                <a
                    href="{{ route('anggota.performances.index', ['search' => $search ?: null, 'event_date' => $eventDate ?: null, 'filter' => $filterValue]) }}"
                    class="btn btn-sm {{ $filter === $filterValue ? 'btn-swara' : 'btn-swara-outline' }}"
                    @if ($filter === $filterValue) aria-current="page" @endif
                >
                    {{ $filterLabel }}
                </a>
            @endforeach
        </nav>
    </div>

    <div class="row row-cols-1 row-cols-lg-2 g-3">
        @forelse ($performances as $performance)
            @php
                $hasPassed = $performance->event_date->toDateString() < $today;
                $isParticipating = $performance->performanceMembers->isNotEmpty();
            @endphp
            <div class="col">
                <article class="swara-card h-100 p-3 d-flex flex-column">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
                        <span class="badge {{ $isParticipating ? 'bg-green-lt text-green' : 'bg-secondary-lt text-secondary' }}">
                            {{ $isParticipating ? 'Anda Terdaftar' : 'Belum Terdaftar' }}
                        </span>
                        <span class="badge {{ $hasPassed ? 'bg-secondary-lt text-secondary' : 'bg-yellow-lt text-yellow' }}">
                            {{ $hasPassed ? 'Selesai' : 'Mendatang' }}
                        </span>
                    </div>
                    <h2 class="h3 fw-semibold text-dark mb-2">{{ $performance->title }}</h2>
                    <p class="small text-secondary mb-2">
                        <i class="fa-regular fa-calendar me-1" aria-hidden="true"></i>
                        {{ $performance->event_date->translatedFormat('d M Y') }}
                        <span class="mx-1" aria-hidden="true">·</span>
                        <i class="fa-solid fa-location-dot me-1" aria-hidden="true"></i>
                        {{ $performance->location ?: 'Lokasi belum dicantumkan' }}
                    </p>
                    @if ($performance->description)
                        <p class="text-secondary small mb-3">{{ Illuminate\Support\Str::limit($performance->description, 150) }}</p>
                    @endif
                    @if ($performance->result_name)
                        <div class="rounded p-2 mb-3" style="background-color: var(--swara-cream-soft);">
                            <span class="small fw-semibold text-dark">Hasil Tim:</span>
                            <span class="small text-secondary">{{ $performance->result_name }}</span>
                        </div>
                    @endif
                    <div class="d-flex justify-content-end mt-auto pt-3 border-top" style="border-color: var(--swara-border) !important;">
                        <a href="{{ route('anggota.performances.show', $performance) }}" class="btn btn-sm btn-swara-outline">
                            Lihat Detail
                        </a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="swara-card p-4 text-center">
                    <h2 class="h4 fw-semibold text-dark">Pertunjukan tidak ditemukan</h2>
                    <p class="text-secondary mb-0">
                        @if ($search !== '' || $eventDate !== '' || $filter !== 'all')
                            Ubah kata pencarian atau filter untuk melihat pertunjukan lainnya.
                        @else
                            Belum ada informasi pertunjukan yang tersedia.
                        @endif
                    </p>
                </div>
            </div>
        @endforelse
    </div>

    @if ($performances->hasPages())
        <div class="mt-4">
            {{ $performances->links('pagination::bootstrap-5') }}
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('form[data-performance-filter]').forEach(function (form) {
            form.addEventListener('submit', function () {
                const button = form.querySelector('button[type="submit"]');

                if (button) {
                    button.disabled = true;
                    button.textContent = button.dataset.loadingText;
                }
            });
        });
    </script>
@endpush
