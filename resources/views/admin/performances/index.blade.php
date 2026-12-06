@extends('layouts.admin')

@section('title', 'Pertunjukan')
@section('breadcrumb', 'Pertunjukan')
@section('page_title', 'Daftar Pertunjukan')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h2 fw-bold text-dark mb-1">Daftar Pertunjukan</h2>
            <p class="text-secondary mb-0">Kelola acara, peserta, dan pencapaian tim angklung.</p>
        </div>
        @if (in_array(auth()->user()->role, ['admin', 'pembina'], true))
            <a href="{{ route('admin.performances.create') }}" class="btn btn-swara flex-shrink-0">
                <i class="fa-solid fa-plus me-2" aria-hidden="true"></i>Tambah Pertunjukan
            </a>
        @endif
    </div>

    <div class="swara-card p-3 mb-4">
        <form action="{{ route('admin.performances.index') }}" method="GET" class="row g-2 align-items-center" data-performance-filter>
            <div class="col-12 col-lg-8">
                <label class="visually-hidden" for="performance-search">Cari judul pertunjukan atau lokasi</label>
                <div class="input-icon">
                    <span class="input-icon-addon" aria-hidden="true">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input
                        id="performance-search"
                        type="search"
                        name="search"
                        class="form-control @if ($filterErrors->has('search')) is-invalid @endif"
                        placeholder="Cari judul pertunjukan atau lokasi..."
                        value="{{ $search }}"
                    >
                </div>
                @if ($filterErrors->has('search'))
                    <div class="invalid-feedback d-block">{{ $filterErrors->first('search') }}</div>
                @endif
            </div>
            <div class="col-12 col-sm-7 col-lg-3">
                <label class="visually-hidden" for="performance-date-filter">Tanggal kegiatan</label>
                <input
                    id="performance-date-filter"
                    type="date"
                    name="event_date"
                    class="form-control @if ($filterErrors->has('event_date')) is-invalid @endif"
                    value="{{ $eventDate }}"
                >
                @if ($filterErrors->has('event_date'))
                    <div class="invalid-feedback d-block">{{ $filterErrors->first('event_date') }}</div>
                @endif
            </div>
            <div class="col-12 col-sm-5 col-lg-1 d-grid">
                <button type="submit" class="btn btn-swara-outline" data-loading-text="Memuat...">Cari</button>
            </div>
        </form>
    </div>

    <div class="swara-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-vcenter card-table mb-0">
                <thead>
                    <tr>
                        <th>Judul Pertunjukan</th>
                        <th>Tanggal Kegiatan</th>
                        <th>Lokasi</th>
                        <th>Hasil / Pencapaian Tim</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($performances as $performance)
                        <tr>
                            <td class="fw-semibold text-dark">{{ $performance->title }}</td>
                            <td class="text-secondary">{{ $performance->event_date->translatedFormat('d M Y') }}</td>
                            <td class="text-secondary">{{ $performance->location ?: 'Belum dicantumkan' }}</td>
                            <td>
                                <span>{{ $performance->result_name ?: 'Belum dicatat' }}</span>
                                <div class="text-secondary small">{{ $performance->performance_members_count }} peserta</div>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.performances.show', $performance) }}" class="btn btn-sm btn-swara-outline">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">
                                @if ($search !== '' || $eventDate !== '')
                                    Tidak ada pertunjukan yang sesuai. Ubah kata pencarian atau tanggal.
                                @else
                                    Belum ada pertunjukan. Tambahkan acara untuk mulai mengelolanya.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($performances->hasPages())
            <div class="p-3 border-top" style="border-color: var(--swara-border) !important;">
                {{ $performances->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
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
