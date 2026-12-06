@extends('layouts.admin')

@section('title', 'Detail dan Riwayat Evaluasi')
@section('breadcrumb', 'Evaluasi Kemampuan › Detail & Riwayat')
@section('page_title', 'Detail dan Riwayat Evaluasi')

@section('content')
    <section class="swara-card p-4 mb-4">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
            <span class="avatar avatar-lg rounded-circle text-white" style="background-color: var(--swara-brown);" aria-hidden="true">
                {{ strtoupper(substr($member->user?->name ?? 'A', 0, 1)) }}
            </span>
            <div>
                <h2 class="h2 fw-bold text-dark mb-1">{{ $member->user?->name ?? 'Nama tidak tersedia' }}</h2>
                <p class="text-secondary mb-0">
                    NIS {{ $member->student_number ?? '-' }}
                    @if ($member->class)
                        · Kelas {{ $member->class }}
                    @endif
                    · Kelompok {{ $member->group?->name ?? '-' }}
                </p>
            </div>
            <a href="{{ route('admin.skill-assessments.index') }}" class="btn btn-swara-outline ms-sm-auto">Kembali</a>
        </div>
    </section>

    <div class="mb-3">
        <h3 class="h3 fw-semibold text-dark mb-0">Riwayat Tanggal Evaluasi</h3>
    </div>

    <div class="d-flex flex-column gap-3">
        @forelse ($assessments as $assessment)
            <article class="swara-card p-3 p-md-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3 pb-3 border-bottom" style="border-color: var(--swara-border) !important;">
                    <h4 class="h4 fw-semibold text-dark mb-0">{{ $assessment->assessment_date->translatedFormat('d F Y') }}</h4>
                    <div class="d-flex align-items-center gap-2">
                        <span class="small text-secondary">Dievaluasi oleh {{ $assessment->assessor?->name ?? 'Pengelola' }}</span>
                        <a href="{{ route('admin.skill-assessments.edit', $assessment) }}" class="btn btn-sm btn-swara-outline">Edit</a>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-12 col-md-4">
                        <div class="p-3 rounded-2 border h-100" style="background-color: var(--swara-cream-soft); border-color: var(--swara-border) !important;">
                            <div class="text-secondary small">Ketepatan Nada</div>
                            <div class="fw-semibold text-dark mt-1">{{ $assessment->note_accuracy === null ? '-' : $assessment->note_accuracy.'/5' }}</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="p-3 rounded-2 border h-100" style="background-color: var(--swara-cream-soft); border-color: var(--swara-border) !important;">
                            <div class="text-secondary small">Tempo</div>
                            <div class="fw-semibold text-dark mt-1">{{ $assessment->tempo === null ? '-' : $assessment->tempo.'/5' }}</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="p-3 rounded-2 border h-100" style="background-color: var(--swara-cream-soft); border-color: var(--swara-border) !important;">
                            <div class="text-secondary small">Kerja Sama</div>
                            <div class="fw-semibold text-dark mt-1">{{ $assessment->teamwork === null ? '-' : $assessment->teamwork.'/5' }}</div>
                        </div>
                    </div>
                </div>

                <p class="small text-secondary mb-2">
                    Skor Gabungan:
                    <span class="fw-semibold text-dark">{{ $assessment->overall_score === null ? '-' : number_format((float) $assessment->overall_score, 2, ',', '.') }}</span>
                </p>
                <p class="small text-secondary mb-0">
                    <span class="fw-semibold text-dark">Catatan Evaluasi:</span>
                    {{ $assessment->evaluation_notes ?: 'Tidak ada catatan.' }}
                </p>
            </article>
        @empty
            <div class="swara-card p-4 text-center text-secondary">Belum ada riwayat evaluasi untuk anggota ini.</div>
        @endforelse
    </div>

    @if ($assessments->hasPages())
        <div class="mt-3">
            {{ $assessments->links('pagination::bootstrap-5') }}
        </div>
    @endif
@endsection
