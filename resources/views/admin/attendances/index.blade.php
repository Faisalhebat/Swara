@extends('layouts.admin')

@section('title', 'Absensi Latihan')
@section('breadcrumb', 'Absensi Latihan')
@section('page_title', 'Absensi Latihan')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-4">
        <div class="text-secondary small">
            Default jadwal rutin setiap hari Rabu. Tambahkan jadwal baru jika ada latihan di hari lain.
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.practice-sessions.create') }}" class="btn btn-swara-outline">
                <i class="fa-regular fa-calendar-plus"></i>Tambah Jadwal Latihan
            </a>
            @if ($selectedSession)
                <a href="{{ route('admin.attendances.export-excel', ['practice_session_id' => $selectedSession->id]) }}" class="btn btn-swara-export">
                    <i class="fa-regular fa-file-excel text-success"></i>Export Excel
                </a>
                <a href="{{ route('admin.attendances.export-pdf', ['practice_session_id' => $selectedSession->id]) }}" class="btn btn-swara-export">
                    <i class="fa-regular fa-file-pdf text-danger"></i>Export PDF
                </a>
            @endif
        </div>
    </div>

    <div class="swara-card p-4 mb-4">
        <form action="{{ route('admin.attendances.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-lg-6">
                <label class="form-label fw-semibold" for="practice_session_id">Pilih Jadwal Latihan</label>
                <select name="practice_session_id" id="practice_session_id" class="form-select" onchange="this.form.submit()">
                    @forelse ($sessions as $session)
                        <option value="{{ $session->id }}" {{ $selectedSession?->id === $session->id ? 'selected' : '' }}>
                            {{ $session->title }} &mdash; {{ $session->practice_date->translatedFormat('D, d M Y') }}
                        </option>
                    @empty
                        <option value="">Belum ada jadwal latihan</option>
                    @endforelse
                </select>
            </div>
            @if ($selectedSession)
                <div class="col-12 col-lg-6 text-secondary small d-flex flex-wrap gap-3 pb-2">
                    <span><i class="fa-regular fa-calendar me-1"></i>{{ $selectedSession->practice_date->translatedFormat('l, d F Y') }}</span>
                    @if ($selectedSession->start_time)
                        <span><i class="fa-regular fa-clock me-1"></i>{{ substr($selectedSession->start_time, 0, 5) }} WIB</span>
                    @endif
                    <span><i class="fa-solid fa-location-dot me-1"></i>{{ $selectedSession->location ?? '-' }}</span>
                </div>
            @endif
        </form>
    </div>

    @if ($selectedSession)
        <!-- Status Sesi & Aksi Libur / Tidak Ada Kegiatan -->
        <div class="swara-card p-3 mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <span class="text-secondary small fw-medium">Status Latihan:</span>
                @if ($selectedSession->status === 'holiday')
                    <span class="badge bg-yellow-lt px-3 py-2">Libur</span>
                @elseif ($selectedSession->status === 'no_activity')
                    <span class="badge bg-secondary-lt px-3 py-2">Tidak Ada Kegiatan</span>
                @else
                    <span class="badge bg-green-lt px-3 py-2">Terjadwal (Aktif)</span>
                @endif
            </div>

            <div class="d-flex flex-wrap gap-2">
                @if ($selectedSession->status !== 'holiday')
                    <form action="{{ route('admin.practice-sessions.update-status', $selectedSession) }}" method="POST" class="m-0">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="holiday">
                        <button type="submit" class="btn btn-sm btn-swara-outline">
                            <i class="fa-solid fa-umbrella-beach"></i>Tandai Libur
                        </button>
                    </form>
                @endif

                @if ($selectedSession->status !== 'no_activity')
                    <form action="{{ route('admin.practice-sessions.update-status', $selectedSession) }}" method="POST" class="m-0">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="no_activity">
                        <button type="submit" class="btn btn-sm btn-swara-outline">
                            <i class="fa-regular fa-calendar-xmark"></i>Tidak Ada Kegiatan
                        </button>
                    </form>
                @endif

                @if ($selectedSession->status !== 'scheduled')
                    <form action="{{ route('admin.practice-sessions.update-status', $selectedSession) }}" method="POST" class="m-0">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="scheduled">
                        <button type="submit" class="btn btn-sm btn-swara">
                            <i class="fa-regular fa-calendar-check"></i>Aktifkan Latihan
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @if ($selectedSession->status !== 'scheduled')
            <div class="swara-card p-5 text-center">
                <div class="mb-2" style="color: var(--swara-brown); font-size: 2rem;">
                    <i class="fa-regular {{ $selectedSession->status === 'holiday' ? 'fa-sun' : 'fa-calendar-xmark' }}"></i>
                </div>
                <h2 class="h3 fw-bold text-dark mb-1">
                    {{ $selectedSession->status === 'holiday' ? 'Latihan Diliburkan' : 'Tidak Ada Kegiatan Latihan' }}
                </h2>
                <p class="text-secondary mb-0">
                    Absensi tidak perlu diisi untuk sesi ini. Klik <strong>Aktifkan Latihan</strong> di atas jika latihan jadi dilaksanakan.
                </p>
            </div>
        @else
        @php
            $recapCounts = [
                'present' => $existingAttendances->where('status', 'present')->count(),
                'sick' => $existingAttendances->where('status', 'sick')->count(),
                'permitted' => $existingAttendances->where('status', 'permitted')->count(),
                'dispensation' => $existingAttendances->where('status', 'dispensation')->count(),
                'absent' => $existingAttendances->where('status', 'absent')->count(),
            ];
        @endphp

        <div class="row row-cols-2 row-cols-md-5 g-3 mb-4">
            <div class="col">
                <div class="swara-card p-3 text-center">
                    <div class="text-secondary small">Hadir</div>
                    <div class="h2 fw-bold text-success mb-0">{{ $recapCounts['present'] }}</div>
                </div>
            </div>
            <div class="col">
                <div class="swara-card p-3 text-center">
                    <div class="text-secondary small">Sakit</div>
                    <div class="h2 fw-bold text-warning mb-0">{{ $recapCounts['sick'] }}</div>
                </div>
            </div>
            <div class="col">
                <div class="swara-card p-3 text-center">
                    <div class="text-secondary small">Izin</div>
                    <div class="h2 fw-bold text-primary mb-0">{{ $recapCounts['permitted'] }}</div>
                </div>
            </div>
            <div class="col">
                <div class="swara-card p-3 text-center">
                    <div class="text-secondary small">Dispen</div>
                    <div class="h2 fw-bold text-info mb-0">{{ $recapCounts['dispensation'] }}</div>
                </div>
            </div>
            <div class="col">
                <div class="swara-card p-3 text-center">
                    <div class="text-secondary small">Alpa</div>
                    <div class="h2 fw-bold text-danger mb-0">{{ $recapCounts['absent'] }}</div>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.attendances.store') }}" method="POST">
            @csrf
            <input type="hidden" name="practice_session_id" value="{{ $selectedSession->id }}">

            <div class="d-flex justify-content-end mb-3">
                <button type="submit" class="btn btn-swara">
                    <i class="fa-regular fa-floppy-disk me-2"></i>Simpan Absensi
                </button>
            </div>

            <div class="swara-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-vcenter card-table mb-0">
                        <thead>
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama Anggota</th>
                                <th>Kelompok</th>
                                <th>Status Kehadiran</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($members as $index => $member)
                                @php
                                    $currentStatus = old("attendances.{$member->id}.status", $existingAttendances->get($member->id)?->status ?? 'present');
                                    $currentNotes = old("attendances.{$member->id}.notes", $existingAttendances->get($member->id)?->notes ?? '');
                                @endphp
                                <tr>
                                    <td class="text-secondary">{{ $index + 1 }}</td>
                                    <td class="fw-semibold text-dark">
                                        {{ $member->user?->name ?? '-' }}
                                        @if ($member->membership_status !== 'active')
                                            <span class="badge bg-secondary-lt ms-1">Tidak Aktif</span>
                                        @endif
                                    </td>
                                    <td class="text-secondary">{{ $member->group?->name ?? '-' }}</td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1" role="group" aria-label="Status Kehadiran">
                                            <input type="radio" class="btn-check" name="attendances[{{ $member->id }}][status]" id="present_{{ $member->id }}" value="present" {{ $currentStatus === 'present' ? 'checked' : '' }}>
                                            <label class="btn btn-sm rounded-pill px-3 btn-outline-success" for="present_{{ $member->id }}">Hadir</label>

                                            <input type="radio" class="btn-check" name="attendances[{{ $member->id }}][status]" id="sick_{{ $member->id }}" value="sick" {{ $currentStatus === 'sick' ? 'checked' : '' }}>
                                            <label class="btn btn-sm rounded-pill px-3 btn-outline-warning" for="sick_{{ $member->id }}">Sakit</label>

                                            <input type="radio" class="btn-check" name="attendances[{{ $member->id }}][status]" id="permitted_{{ $member->id }}" value="permitted" {{ $currentStatus === 'permitted' ? 'checked' : '' }}>
                                            <label class="btn btn-sm rounded-pill px-3 btn-outline-primary" for="permitted_{{ $member->id }}">Izin</label>

                                            <input type="radio" class="btn-check" name="attendances[{{ $member->id }}][status]" id="dispensation_{{ $member->id }}" value="dispensation" {{ $currentStatus === 'dispensation' ? 'checked' : '' }}>
                                            <label class="btn btn-sm rounded-pill px-3 btn-outline-info" for="dispensation_{{ $member->id }}">Dispen</label>

                                            <input type="radio" class="btn-check" name="attendances[{{ $member->id }}][status]" id="absent_{{ $member->id }}" value="absent" {{ $currentStatus === 'absent' ? 'checked' : '' }}>
                                            <label class="btn btn-sm rounded-pill px-3 btn-outline-danger" for="absent_{{ $member->id }}">Alpa</label>
                                        </div>
                                    </td>
                                    <td>
                                        <input
                                            type="text"
                                            name="attendances[{{ $member->id }}][notes]"
                                            class="form-control form-control-sm"
                                            placeholder="Catatan opsional..."
                                            value="{{ $currentNotes }}"
                                        >
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-secondary py-4">
                                        Belum ada anggota aktif yang terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </form>
        @endif
    @else
        <div class="swara-card p-5 text-center">
            <div class="text-secondary mb-3">
                Belum ada jadwal latihan. Buat jadwal latihan terlebih dahulu untuk mencatat atau melihat rekap absensi.
            </div>
            @if (in_array(auth()->user()->role, ['admin', 'pembina']))
                <a href="{{ route('admin.practice-sessions.create') }}" class="btn btn-swara">
                    <i class="fa-regular fa-calendar-plus me-2"></i>Buat Jadwal Latihan
                </a>
            @endif
        </div>
    @endif
@endsection
