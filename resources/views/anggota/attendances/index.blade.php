@extends('layouts.anggota')

@section('title', 'Absensi Saya')

@section('content')
    <div class="mb-4">
        <h1 class="h2 fw-bold text-dark mb-1">Rekap Absensi Saya</h1>
        <p class="text-secondary mb-0">Riwayat kehadiran pribadi Anda pada setiap sesi latihan.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="swara-card p-3 text-center">
                <div class="text-secondary small">Hadir</div>
                <div class="h2 fw-bold text-success mb-0">{{ $counts['present'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="swara-card p-3 text-center">
                <div class="text-secondary small">Sakit</div>
                <div class="h2 fw-bold text-warning mb-0">{{ $counts['sick'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="swara-card p-3 text-center">
                <div class="text-secondary small">Izin</div>
                <div class="h2 fw-bold text-primary mb-0">{{ $counts['permitted'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="swara-card p-3 text-center">
                <div class="text-secondary small">Alpa</div>
                <div class="h2 fw-bold text-danger mb-0">{{ $counts['absent'] }}</div>
            </div>
        </div>
    </div>

    <div class="swara-card overflow-hidden">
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
                    @forelse ($attendances as $attendance)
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
                                @else
                                    <span class="badge bg-red-lt">Alpa</span>
                                @endif
                            </td>
                            <td class="text-secondary">{{ $attendance->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary py-4">
                                Belum ada catatan kehadiran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($attendances instanceof \Illuminate\Pagination\LengthAwarePaginator && $attendances->hasPages())
            <div class="p-3 border-top" style="border-color: var(--swara-border) !important;">
                {{ $attendances->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
