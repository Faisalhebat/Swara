@extends('layouts.admin')

@section('title', 'Detail Jadwal Latihan')
@section('breadcrumb', 'Jadwal Latihan › Detail Jadwal')
@section('page_title', 'Detail Jadwal Latihan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h2 fw-bold text-dark mb-1">{{ $practiceSession->title }}</h2>
            <div class="text-secondary small">
                <i class="fa-regular fa-calendar me-1"></i>{{ $practiceSession->practice_date->translatedFormat('l, d F Y') }}
                @if ($practiceSession->start_time)
                    &bull; {{ substr($practiceSession->start_time, 0, 5) }}
                    @if ($practiceSession->end_time)
                        &ndash; {{ substr($practiceSession->end_time, 0, 5) }}
                    @endif
                    WIB
                @endif
                &bull; {{ $practiceSession->location ?? '-' }}
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.attendances.index', ['practice_session_id' => $practiceSession->id]) }}" class="btn btn-swara">
                <i class="fa-solid fa-clipboard-check me-2"></i>Catat Absensi Sesi Ini
            </a>
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.practice-sessions.edit', $practiceSession) }}" class="btn btn-swara-edit">
                    <i class="fa-regular fa-pen-to-square"></i>Edit
                </a>
                <form action="{{ route('admin.practice-sessions.destroy', $practiceSession) }}" method="POST" class="m-0"
                    onsubmit="return confirm('Hapus jadwal latihan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-swara-delete">
                        <i class="fa-regular fa-trash-can"></i>Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="swara-card p-4 mb-4">
        <h3 class="h4 fw-bold text-dark mb-2">Deskripsi Latihan</h3>
        <p class="text-secondary mb-0">{{ $practiceSession->description ?: 'Tidak ada deskripsi tambahan.' }}</p>
    </div>

    <div class="swara-card overflow-hidden">
        <div class="p-3 border-bottom" style="border-color: var(--swara-border) !important;">
            <h3 class="h4 fw-bold text-dark mb-0">Rekap Kehadiran Sesi Ini</h3>
        </div>
        <div class="table-responsive">
            <table class="table table-vcenter card-table mb-0">
                <thead>
                    <tr>
                        <th>Nama Anggota</th>
                        <th>Kelompok</th>
                        <th>Status</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($practiceSession->attendances as $attendance)
                        <tr>
                            <td class="fw-semibold text-dark">{{ $attendance->member?->user?->name ?? '-' }}</td>
                            <td class="text-secondary">{{ $attendance->member?->group?->name ?? '-' }}</td>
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
                                Belum ada catatan absensi untuk sesi latihan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
