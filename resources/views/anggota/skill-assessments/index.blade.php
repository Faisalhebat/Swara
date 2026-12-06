@extends('layouts.anggota')

@section('title', 'Evaluasi Saya')

@section('content')
    <section class="swara-card p-4 mb-4">
        <div class="d-flex align-items-center gap-3">
            <span class="avatar avatar-lg rounded-circle text-white" style="background-color: var(--swara-brown);" aria-hidden="true">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </span>
            <div>
                <h1 class="h2 fw-bold text-dark mb-1">Evaluasi Kemampuan Saya</h1>
                <p class="text-secondary mb-0">
                    {{ auth()->user()->name }}
                    @if ($member)
                        @if ($member->student_number)
                            · NIS {{ $member->student_number }}
                        @endif
                        · Kelompok {{ $member->group?->name ?? '-' }}
                    @endif
                </p>
            </div>
        </div>
    </section>

    <div class="mb-3">
        <h2 class="h3 fw-semibold text-dark mb-0">Riwayat Evaluasi dari Pembina</h2>
    </div>

    <div class="d-flex flex-column gap-3">
        @forelse ($assessments as $assessment)
            <article class="swara-card p-3 p-md-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-1 mb-3 pb-3 border-bottom" style="border-color: var(--swara-border) !important;">
                    <h3 class="h4 fw-semibold text-dark mb-0">{{ $assessment->assessment_date->translatedFormat('d F Y') }}</h3>
                    <span class="small text-secondary">Dievaluasi oleh {{ $assessment->assessor?->name ?? 'Pembina' }}</span>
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
            <div class="swara-card p-4 text-center text-secondary">
                Belum ada evaluasi kemampuan yang tercatat untuk akun Anda.
            </div>
        @endforelse
    </div>

    @if ($assessments->hasPages())
        <div class="mt-3">
            {{ $assessments->links('pagination::bootstrap-5') }}
        </div>
    @endif
@endsection
