@extends('layouts.anggota')

@section('title', 'Detail Pertunjukan')

@section('content')
    <div class="mb-3">
        <a href="{{ route('anggota.performances.index') }}" class="link-secondary text-decoration-none">
            <i class="fa-solid fa-arrow-left me-2" aria-hidden="true"></i>Kembali ke Daftar Pertunjukan
        </a>
    </div>

    <section class="swara-card p-4 mb-3" aria-labelledby="member-performance-title">
        <div class="d-flex flex-column flex-sm-row align-items-sm-start justify-content-between gap-2">
            <h1 id="member-performance-title" class="h2 fw-bold text-dark mb-0">{{ $performance->title }}</h1>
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
                <h2 class="h6 text-uppercase text-secondary mb-2">Deskripsi Pertunjukan</h2>
                <p class="text-dark mb-0">{{ $performance->description }}</p>
            </div>
        @endif
    </section>

    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-6">
            <section class="swara-card h-100 p-4" aria-labelledby="participation-title">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                    <h2 id="participation-title" class="h4 fw-semibold text-dark mb-0">Informasi Keikutsertaan Anda</h2>
                    <span class="badge {{ $participation ? 'bg-green-lt text-green' : 'bg-secondary-lt text-secondary' }}">
                        {{ $participation ? 'Berpartisipasi' : 'Belum Terdaftar' }}
                    </span>
                </div>
                @if ($member)
                    <dl class="row mb-2">
                        <div class="col-6">
                            <dt class="text-secondary small">Nama Anggota</dt>
                            <dd class="fw-semibold text-dark">{{ $member->user?->name ?? 'Nama tidak tersedia' }}</dd>
                        </div>
                        <div class="col-6">
                            <dt class="text-secondary small">Kelompok Tugas</dt>
                            <dd class="fw-semibold text-dark">{{ $member->group?->name ?? 'Belum ditentukan' }}</dd>
                        </div>
                    </dl>
                    <p class="text-secondary small mb-0">
                        {{ $participation ? 'Anda tercatat sebagai peserta pertunjukan ini.' : 'Anda belum tercatat sebagai peserta pertunjukan ini.' }}
                    </p>
                @else
                    <p class="text-secondary mb-0">Data keanggotaan untuk akun ini belum tersedia.</p>
                @endif
            </section>
        </div>
        <div class="col-12 col-lg-6">
            <section class="swara-card h-100 p-4" aria-labelledby="member-team-result-title">
                <h2 id="member-team-result-title" class="h4 fw-semibold text-dark mb-3">Hasil dan Pencapaian Tim</h2>
                @if ($performance->result_name || $performance->result_description)
                    @if ($performance->result_name)
                        <p class="fw-semibold text-dark mb-2">{{ $performance->result_name }}</p>
                    @endif
                    <p class="text-secondary mb-0">{{ $performance->result_description ?: 'Belum ada uraian hasil tim.' }}</p>
                @else
                    <p class="text-secondary mb-0">Hasil tim belum dicatat.</p>
                @endif
            </section>
        </div>
    </div>

    <section class="swara-card overflow-hidden" aria-labelledby="attending-members-title">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 p-3">
            <div>
                <h2 id="attending-members-title" class="h4 fw-semibold text-dark mb-1">Daftar Anggota yang Mengikuti</h2>
                <p class="text-secondary small mb-0">Anggota terdaftar beserta kelompoknya.</p>
            </div>
            <span class="badge bg-secondary-lt text-secondary">{{ $performance->performanceMembers->count() }} Peserta</span>
        </div>
        <div class="table-responsive">
            <table class="table table-vcenter card-table mb-0">
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Nama Anggota</th>
                        <th>Kelas</th>
                        <th>Kelompok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($performance->performanceMembers as $index => $performanceMember)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold text-dark">{{ $performanceMember->member->user?->name ?? 'Nama tidak tersedia' }}</td>
                            <td>{{ $performanceMember->member->class ?: '-' }}</td>
                            <td>{{ $performanceMember->member->group?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary py-4">
                                Belum ada anggota yang terdaftar pada pertunjukan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
