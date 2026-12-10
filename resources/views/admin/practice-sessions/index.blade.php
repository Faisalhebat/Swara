@extends('layouts.admin')

@section('title', 'Jadwal Latihan')
@section('breadcrumb', 'Jadwal Latihan')
@section('page_title', 'Jadwal Latihan')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h2 fw-bold text-dark mb-1">Daftar Jadwal Latihan</h2>
            <p class="text-secondary mb-0">
                Informasi sesi latihan rutin dan gladi persiapan pertunjukan.
            </p>
        </div>
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.practice-sessions.create') }}" class="btn btn-swara">
                <i class="fa-regular fa-calendar-plus me-2"></i>Tambah Jadwal
            </a>
        @endif
    </div>

    <div class="swara-card p-3 mb-4">
        <form action="{{ route('admin.practice-sessions.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-icon">
                    <span class="input-icon-addon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari judul latihan atau lokasi..."
                        value="{{ $search }}"
                    >
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <input
                    type="date"
                    name="date"
                    class="form-control"
                    value="{{ $date }}"
                    aria-label="Cari berdasarkan tanggal"
                    onchange="this.form.submit()"
                >
            </div>
            <div class="col-12 col-sm-6 col-md-4 d-flex flex-wrap flex-sm-nowrap gap-2 justify-content-md-end">
                <select name="sort" class="form-select" style="max-width: 210px;" onchange="this.form.submit()" aria-label="Urutkan berdasarkan tanggal">
                    <option value="asc" {{ $sort === 'asc' ? 'selected' : '' }}>Tanggal: Terlama → Terbaru</option>
                    <option value="desc" {{ $sort === 'desc' ? 'selected' : '' }}>Tanggal: Terbaru → Terlama</option>
                </select>
                <button type="submit" class="btn btn-swara-outline flex-shrink-0">Cari Jadwal</button>
                @if ($search !== '' || $date !== '')
                    <a href="{{ route('admin.practice-sessions.index', ['sort' => $sort]) }}" class="btn btn-swara-outline flex-shrink-0">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="swara-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-vcenter card-table mb-0">
                <thead>
                    <tr>
                        <th>Judul Latihan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Lokasi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sessions as $session)
                        <tr>
                            <td class="fw-semibold text-dark">
                                {{ $session->title }}
                                @if ($session->status === 'holiday')
                                    <span class="badge bg-yellow-lt ms-1">Libur</span>
                                @elseif ($session->status === 'no_activity')
                                    <span class="badge bg-secondary-lt ms-1">Tidak Ada Kegiatan</span>
                                @endif
                            </td>
                            <td class="text-secondary">{{ $session->practice_date->translatedFormat('l, d M Y') }}</td>
                            <td class="text-secondary">
                                @if ($session->start_time)
                                    {{ substr($session->start_time, 0, 5) }}
                                    @if ($session->end_time)
                                        &ndash; {{ substr($session->end_time, 0, 5) }}
                                    @endif
                                    WIB
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-secondary">{{ $session->location ?? '-' }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.practice-sessions.show', $session) }}" class="btn btn-sm btn-swara-outline">Detail</a>
                                    @if (auth()->user()->role === 'admin')
                                        <a href="{{ route('admin.practice-sessions.edit', $session) }}" class="btn btn-sm btn-swara-edit">
                                            <i class="fa-regular fa-pen-to-square"></i>Edit
                                        </a>
                                        <form action="{{ route('admin.practice-sessions.destroy', $session) }}" method="POST" class="m-0"
                                            onsubmit="return confirm('Hapus jadwal latihan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-swara-delete">
                                                <i class="fa-regular fa-trash-can"></i>Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">
                                Belum ada jadwal latihan yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($sessions->hasPages())
            <div class="p-3 border-top" style="border-color: var(--swara-border) !important;">
                {{ $sessions->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
