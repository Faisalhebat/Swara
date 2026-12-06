@extends('layouts.anggota')

@section('title', 'Beranda Anggota')

@section('content')
    <!-- Banner Sambutan Anggota -->
    <div class="swara-card p-4 mb-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <span class="avatar avatar-lg rounded-circle text-white" style="background-color: var(--swara-brown);">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </span>
                <div>
                    <div class="text-secondary small mb-1">
                        Anggota {{ $member?->membership_status === 'active' ? 'Aktif' : 'Nonaktif' }}
                        @if ($member?->student_number)
                            &bull; NIS {{ $member->student_number }}
                        @endif
                    </div>
                    <h1 class="h2 fw-bold text-dark mb-1">Halo, {{ $user->name }}</h1>
                    <div class="text-secondary small">
                        {{ $member?->class ?? 'Kelas belum diatur' }}
                        @if ($member?->group)
                            &bull; Kelompok <strong>{{ $member->group->name }}</strong>
                        @endif
                    </div>
                </div>
            </div>

            <div class="p-3 rounded-3 border" style="background-color: var(--swara-cream-soft); border-color: var(--swara-border) !important;">
                <div class="text-secondary small mb-1">Latihan Berikutnya</div>
                @if ($nextPractice)
                    <div class="fw-bold text-dark">
                        <i class="fa-regular fa-calendar me-1" style="color: var(--swara-brown);"></i>
                        {{ $nextPractice->practice_date->translatedFormat('D, d M') }}
                        @if ($nextPractice->start_time)
                            &bull; {{ substr($nextPractice->start_time, 0, 5) }} WIB
                        @endif
                    </div>
                    <div class="text-secondary small">{{ $nextPractice->location ?? 'Lokasi belum ditentukan' }}</div>
                @else
                    <div class="fw-semibold text-dark">Belum ada jadwal latihan</div>
                @endif
            </div>
        </div>
    </div>

    <!-- 2 Kartu Ringkasan: Kehadiran & Evaluasi -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-6">
            <div class="swara-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h2 class="h3 fw-bold text-dark mb-0">Ringkasan Kehadiran Saya</h2>
                        <div class="text-secondary small">Rekap kehadiran latihan pribadi Anda</div>
                    </div>
                    <a href="{{ route('anggota.attendances.index') }}" class="text-secondary small text-decoration-none">Lihat rekap</a>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-3">
                        <div class="p-2 rounded-3 text-center" style="background-color: #e6f6ec; color: #198754;">
                            <div class="small">Hadir</div>
                            <div class="h2 fw-bold mb-0">{{ $attendanceCounts['present'] }}</div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 rounded-3 text-center" style="background-color: #fff6db; color: #996500;">
                            <div class="small">Sakit</div>
                            <div class="h2 fw-bold mb-0">{{ $attendanceCounts['sick'] }}</div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 rounded-3 text-center" style="background-color: #e7f0ff; color: #0d6efd;">
                            <div class="small">Izin</div>
                            <div class="h2 fw-bold mb-0">{{ $attendanceCounts['permitted'] }}</div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 rounded-3 text-center" style="background-color: #fde8e8; color: #dc3545;">
                            <div class="small">Alpa</div>
                            <div class="h2 fw-bold mb-0">{{ $attendanceCounts['absent'] }}</div>
                        </div>
                    </div>
                </div>

                <div class="text-secondary small">
                    @if ($latestAttendance)
                        Catatan terakhir: {{ $latestAttendance->practiceSession?->title ?? 'Sesi Latihan' }}
                        ({{ $latestAttendance->practiceSession?->practice_date?->translatedFormat('d F Y') }}).
                    @else
                        Belum ada catatan kehadiran latihan.
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="swara-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h2 class="h3 fw-bold text-dark mb-0">Evaluasi Kemampuan Saya</h2>
                        <div class="text-secondary small">
                            @if ($latestAssessment)
                                Penilaian terbaru oleh Pembina ({{ $latestAssessment->assessment_date->translatedFormat('d F Y') }})
                            @else
                                Belum ada penilaian kemampuan
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('anggota.skill-assessments.index') }}" class="text-secondary small text-decoration-none">Riwayat evaluasi</a>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <div class="p-3 rounded-3 border" style="background-color: var(--swara-cream-soft); border-color: var(--swara-border) !important;">
                            <div class="text-secondary small">Ketepatan Nada</div>
                            <div class="fw-bold text-dark mt-1">{{ $latestAssessment?->note_accuracy ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded-3 border" style="background-color: var(--swara-cream-soft); border-color: var(--swara-border) !important;">
                            <div class="text-secondary small">Tempo</div>
                            <div class="fw-bold text-dark mt-1">{{ $latestAssessment?->tempo ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded-3 border" style="background-color: var(--swara-cream-soft); border-color: var(--swara-border) !important;">
                            <div class="text-secondary small">Kerja Sama</div>
                            <div class="fw-bold text-dark mt-1">{{ $latestAssessment?->teamwork ?? '-' }}</div>
                        </div>
                    </div>
                </div>

                <div class="text-secondary small">
                    <strong>Catatan Pembina:</strong>
                    {{ $latestAssessment?->evaluation_notes ?? 'Belum ada catatan evaluasi.' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Banner Pertunjukan Terdekat -->
    <div class="swara-card p-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="p-3 rounded-3" style="background-color: var(--swara-cream-soft); color: var(--swara-brown);">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                </div>
                <div>
                    @if ($nextPerformance)
                        <div class="fw-bold text-dark">Pertunjukan Terdekat: {{ $nextPerformance->title }}</div>
                        <div class="text-secondary small">
                            {{ $nextPerformance->event_date->translatedFormat('l, d F Y') }}
                            &bull; {{ $nextPerformance->location ?? '-' }}
                        </div>
                    @else
                        <div class="fw-bold text-dark">Belum Ada Pertunjukan Terdekat</div>
                        <div class="text-secondary small">Informasi pertunjukan sekolah akan tampil di sini.</div>
                    @endif
                </div>
            </div>
            <a href="{{ route('anggota.songs.index') }}" class="btn btn-swara-outline">Lihat Lagu Latihan</a>
        </div>
    </div>
@endsection
