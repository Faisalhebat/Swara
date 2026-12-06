@extends('layouts.admin')

@section('title', 'Detail Pertunjukan')
@section('breadcrumb', 'Pertunjukan / Detail')
@section('page_title', 'Detail Pertunjukan')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-3">
        <a href="{{ route('admin.performances.index') }}" class="link-secondary text-decoration-none">
            <i class="fa-solid fa-arrow-left me-2" aria-hidden="true"></i>Kembali ke Daftar Pertunjukan
        </a>
        @if (in_array(auth()->user()->role, ['admin', 'pembina'], true))
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.performances.edit', $performance) }}" class="btn btn-swara-edit">
                    <i class="fa-regular fa-pen-to-square"></i>Edit Pertunjukan
                </a>
                <form action="{{ route('admin.performances.destroy', $performance) }}" method="POST" onsubmit="return confirm('Hapus pertunjukan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-swara-delete">
                        <i class="fa-regular fa-trash-can"></i>Hapus Pertunjukan
                    </button>
                </form>
            </div>
        @endif
    </div>

    <section class="swara-card p-4 mb-3" aria-labelledby="performance-title">
        <div class="d-flex flex-column flex-sm-row align-items-sm-start justify-content-between gap-2">
            <h2 id="performance-title" class="h3 fw-bold text-dark mb-0">{{ $performance->title }}</h2>
            <span class="badge {{ $performance->event_date->toDateString() < today()->toDateString() ? 'bg-secondary-lt text-secondary' : 'bg-yellow-lt text-yellow' }}">
                {{ $performance->event_date->toDateString() < today()->toDateString() ? 'Selesai' : 'Mendatang' }}
            </span>
        </div>
        <div class="d-flex flex-wrap gap-3 small text-secondary mt-2">
            <span><i class="fa-regular fa-calendar me-1" aria-hidden="true"></i>{{ $performance->event_date->translatedFormat('d M Y') }}</span>
            <span><i class="fa-solid fa-location-dot me-1" aria-hidden="true"></i>{{ $performance->location ?: 'Lokasi belum dicantumkan' }}</span>
        </div>
        @if ($performance->description)
            <div class="border-top mt-3 pt-3" style="border-color: var(--swara-border) !important;">
                <h3 class="h6 text-uppercase text-secondary mb-2">Deskripsi Pertunjukan</h3>
                <p class="text-dark mb-0">{{ $performance->description }}</p>
            </div>
        @endif
    </section>

    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-6">
            <section class="swara-card h-100 p-4" aria-labelledby="team-result-title">
                <h2 id="team-result-title" class="h4 fw-semibold text-dark mb-3">Hasil dan Pencapaian Tim</h2>
                @if ($performance->result_name || $performance->result_description)
                    @if ($performance->result_name)
                        <p class="fw-semibold mb-2">{{ $performance->result_name }}</p>
                    @endif
                    <p class="text-secondary mb-0">{{ $performance->result_description ?: 'Belum ada uraian hasil tim.' }}</p>
                @else
                    <p class="text-secondary mb-0">Hasil tim belum dicatat.</p>
                @endif
            </section>
        </div>
        <div class="col-12 col-lg-6">
            <section class="swara-card h-100 p-4" aria-labelledby="participant-management-title">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h2 id="participant-management-title" class="h4 fw-semibold text-dark mb-1">Peserta Pertunjukan</h2>
                        <p class="text-secondary small mb-0">{{ $performance->performanceMembers->count() }} peserta terdaftar</p>
                    </div>
                </div>

                @if ($errors->has('member_id'))
                    <div class="alert alert-danger" role="alert">{{ $errors->first('member_id') }}</div>
                @endif

                @if (in_array(auth()->user()->role, ['admin', 'pembina', 'pengurus'], true))
                    @if ($availableMembers->isNotEmpty())
                        <form action="{{ route('admin.performances.participants.store', $performance) }}" method="POST" class="row g-2 align-items-end mb-4">
                            @csrf
                            <div class="col-12 col-sm">
                                <label for="add-participant" class="form-label fw-semibold">Tambah Anggota</label>
                                <select id="add-participant" name="member_id" class="form-select" required>
                                    <option value="">Pilih anggota</option>
                                    @foreach ($availableMembers as $member)
                                        <option value="{{ $member->id }}" @selected((string) old('member_id') === (string) $member->id)>
                                            {{ $member->user?->name ?? 'Nama tidak tersedia' }} / {{ $member->group?->name ?? 'Tanpa kelompok' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-auto d-grid">
                                <button type="submit" class="btn btn-swara">Tambah Peserta</button>
                            </div>
                        </form>
                    @else
                        <p class="text-secondary small mb-4">Semua anggota sudah terdaftar atau belum ada data anggota.</p>
                    @endif
                @endif

                <div class="table-responsive">
                    <table class="table table-vcenter mb-0">
                        <thead>
                            <tr>
                                <th>Nama Anggota</th>
                                <th>Kelas</th>
                                <th>Kelompok</th>
                                @if (in_array(auth()->user()->role, ['admin', 'pembina'], true))
                                    <th>Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($performance->performanceMembers as $performanceMember)
                                <tr>
                                    <td class="fw-semibold text-dark">{{ $performanceMember->member->user?->name ?? 'Nama tidak tersedia' }}</td>
                                    <td>{{ $performanceMember->member->class ?: '-' }}</td>
                                    <td>{{ $performanceMember->member->group?->name ?? '-' }}</td>
                                    @if (in_array(auth()->user()->role, ['admin', 'pembina'], true))
                                        <td>
                                            <form
                                                action="{{ route('admin.performances.participants.destroy', [$performance, $performanceMember]) }}"
                                                method="POST"
                                                onsubmit="return confirm('Hapus peserta ini dari pertunjukan?')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-swara-delete"
                                                    aria-label="Hapus peserta {{ $performanceMember->member->user?->name ?? 'ini' }}"
                                                >
                                                    <i class="fa-regular fa-trash-can"></i>Hapus
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ in_array(auth()->user()->role, ['admin', 'pembina', 'pengurus'], true) ? 4 : 3 }}" class="text-center text-secondary py-4">
                                        Belum ada peserta yang terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection
