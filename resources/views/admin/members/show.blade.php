@extends('layouts.admin')

@section('title', 'Detail Anggota')
@section('breadcrumb', 'Data Anggota › Detail Anggota')
@section('page_title', 'Detail Anggota')

@section('content')
    <div class="d-flex justify-content-end gap-2 mb-3">
        <a href="{{ route('admin.members.index') }}" class="btn btn-swara-outline">Kembali</a>
        <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-swara">
            <i class="fa-regular fa-pen-to-square"></i>Edit Data
        </a>
    </div>

    <!-- Kartu Profil Anggota -->
    <div class="swara-card p-4 mb-4">
        <div class="d-flex align-items-center gap-3">
            <span class="avatar avatar-lg rounded-circle text-white" style="background-color: var(--swara-brown);">
                {{ strtoupper(substr($member->user?->name ?? 'A', 0, 1)) }}
            </span>
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h2 class="h2 fw-bold text-dark mb-0">{{ $member->user?->name ?? '-' }}</h2>
                    @if ($member->membership_status === 'active')
                        <span class="badge bg-green-lt">Aktif</span>
                    @else
                        <span class="badge bg-secondary-lt">Tidak Aktif</span>
                    @endif
                </div>
                <div class="text-secondary small">
                    NIS {{ $member->student_number ?? '-' }}
                    &bull; Kelas {{ $member->class ?? '-' }}
                    &bull; Kelompok <strong>{{ $member->group?->name ?? '-' }}</strong>
                </div>
                <div class="text-secondary small">
                    {{ $member->user?->email ?? '-' }} &bull; Role: <span class="text-capitalize">{{ $member->user?->role ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab Riwayat Kehadiran & Evaluasi -->
    <div class="swara-card p-4">
        <ul class="nav nav-tabs mb-4" role="tablist">
            <li class="nav-item" role="presentation">
                <a href="#tab-kehadiran" class="nav-link active fw-semibold" data-bs-toggle="tab" role="tab" aria-selected="true">
                    Riwayat Kehadiran
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="#tab-evaluasi" class="nav-link fw-semibold" data-bs-toggle="tab" role="tab" aria-selected="false">
                    Riwayat Evaluasi Kemampuan
                </a>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane active show" id="tab-kehadiran" role="tabpanel">
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-3" style="background-color: #e6f6ec; color: #198754;">
                            <div class="small">Hadir</div>
                            <div class="h2 fw-bold mb-0">{{ $attendanceCounts['present'] }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-3" style="background-color: #fff6db; color: #996500;">
                            <div class="small">Sakit</div>
                            <div class="h2 fw-bold mb-0">{{ $attendanceCounts['sick'] }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-3" style="background-color: #e7f0ff; color: #0d6efd;">
                            <div class="small">Izin</div>
                            <div class="h2 fw-bold mb-0">{{ $attendanceCounts['permitted'] }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-3" style="background-color: #fde8e8; color: #dc3545;">
                            <div class="small">Alpa</div>
                            <div class="h2 fw-bold mb-0">{{ $attendanceCounts['absent'] }}</div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-vcenter card-table mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Sesi Latihan</th>
                                <th>Status</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($member->attendances as $attendance)
                                <tr>
                                    <td class="text-secondary">{{ $attendance->practiceSession?->practice_date?->translatedFormat('d M Y') ?? '-' }}</td>
                                    <td class="fw-semibold text-dark">{{ $attendance->practiceSession?->title ?? '-' }}</td>
                                    <td>
                                        @if ($attendance->status === 'present')
                                            <span class="badge bg-green-lt">Hadir</span>
                                        @elseif ($attendance->status === 'sick')
                                            <span class="badge bg-yellow-lt">Sakit</span>
                                        @elseif ($attendance->status === 'permitted')
                                            <span class="badge bg-blue-lt">Izin</span>
                                        @elseif ($attendance->status === 'dispensation')
                                            <span class="badge bg-cyan-lt">Dispen</span>
                                        @else
                                            <span class="badge bg-red-lt">Alpa</span>
                                        @endif
                                    </td>
                                    <td class="text-secondary">{{ $attendance->notes ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">Belum ada riwayat kehadiran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane" id="tab-evaluasi" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-vcenter card-table mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Ketepatan Nada</th>
                                <th>Tempo</th>
                                <th>Kerja Sama</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($member->skillAssessments as $assessment)
                                <tr>
                                    <td class="text-secondary">{{ $assessment->assessment_date->translatedFormat('d M Y') }}</td>
                                    <td>{{ $assessment->note_accuracy ?? '-' }}</td>
                                    <td>{{ $assessment->tempo ?? '-' }}</td>
                                    <td>{{ $assessment->teamwork ?? '-' }}</td>
                                    <td class="text-secondary">{{ $assessment->evaluation_notes ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-secondary py-4">Belum ada riwayat evaluasi kemampuan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
