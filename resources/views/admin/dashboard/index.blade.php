@extends('layouts.admin')

@section('title', 'Dashboard Pengelola')
@section('breadcrumb', 'Dashboard')
@section('page_title', 'Dashboard Pengelola')

@section('content')
    <!-- Banner Sambutan -->
    <div class="swara-card p-4 mb-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <div class="text-secondary small mb-1 text-capitalize">
                    {{ $user->role }} Seni Budaya Angklung &bull; Swara
                </div>
                <h2 class="h1 fw-bold text-dark mb-1">Selamat Datang, {{ $user->name }}</h2>
                <p class="text-secondary mb-0">
                    Pantau jadwal latihan minggu ini, kehadiran anggota, dan persiapan pertunjukan mendatang.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.attendances.index') }}" class="btn btn-swara">
                    <i class="fa-solid fa-clipboard-check me-2"></i>Catat Absensi
                </a>
                <a href="{{ route('admin.members.create') }}" class="btn btn-swara-outline">
                    <i class="fa-solid fa-user-plus me-2"></i>Tambah Anggota
                </a>
            </div>
        </div>
    </div>

    <!-- 4 Kartu Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="swara-card p-3 h-100">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="text-secondary small mb-1">Anggota Aktif</div>
                        <div class="h2 fw-bold text-dark mb-1">{{ $activeMembersCount }} Siswa</div>
                        <div class="text-secondary small">{{ $groupsCount }} kelompok latihan aktif</div>
                    </div>
                    <div class="stat-icon-box">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="swara-card p-3 h-100">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="text-secondary small mb-1">Jadwal Bulan Ini</div>
                        <div class="h2 fw-bold text-dark mb-1">{{ $monthlySessionsCount }} Sesi</div>
                        <div class="text-secondary small">
                            @if ($nextPractice)
                                {{ $nextPractice->practice_date->translatedFormat('D, d M') }}
                            @else
                                Belum ada jadwal mendatang
                            @endif
                        </div>
                    </div>
                    <div class="stat-icon-box">
                        <i class="fa-regular fa-calendar"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="swara-card p-3 h-100">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="text-secondary small mb-1">Kehadiran Terakhir</div>
                        <div class="h2 fw-bold text-dark mb-1">{{ $latestAttendanceStats['present'] }} / {{ $activeMembersCount }}</div>
                        <div class="text-secondary small">
                            {{ $latestAttendanceStats['permitted'] }} Izin &bull;
                            {{ $latestAttendanceStats['sick'] }} Sakit &bull;
                            {{ $latestAttendanceStats['absent'] }} Alpa
                        </div>
                    </div>
                    <div class="stat-icon-box" style="background-color: #e6f6ec; color: #198754;">
                        <i class="fa-regular fa-circle-check"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="swara-card p-3 h-100">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="text-secondary small mb-1">Kegiatan Terdekat</div>
                        <div class="h2 fw-bold text-dark mb-1 text-truncate" style="max-width: 170px;">
                            {{ $nextPerformance ? $nextPerformance->title : 'Belum ada' }}
                        </div>
                        <div class="text-secondary small">
                            @if ($nextPerformance)
                                {{ $nextPerformance->event_date->translatedFormat('d M') }} &bull; {{ $nextPerformance->location ?? '-' }}
                            @else
                                Belum ada pertunjukan terjadwal
                            @endif
                        </div>
                    </div>
                    <div class="stat-icon-box">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Konten Utama 2 Kolom -->
    <div class="row g-3">
        <!-- Jadwal Latihan Terdekat -->
        <div class="col-12 col-lg-8">
            <div class="swara-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h3 class="h3 fw-bold text-dark mb-0">Jadwal Latihan Terdekat</h3>
                        <div class="text-secondary small">Ringkasan sesi latihan rutin dan status absensi</div>
                    </div>
                    <a href="{{ route('admin.practice-sessions.index') }}" class="text-secondary small text-decoration-none">Lihat semua</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead>
                            <tr>
                                <th>Sesi Latihan</th>
                                <th>Tanggal &amp; Waktu</th>
                                <th>Lokasi</th>
                                <th>Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($upcomingSessions as $session)
                                <tr>
                                    <td class="fw-semibold text-dark">{{ $session->title }}</td>
                                    <td class="text-secondary small">
                                        {{ $session->practice_date->translatedFormat('D, d M') }}
                                        @if ($session->start_time)
                                            &bull; {{ substr($session->start_time, 0, 5) }}
                                        @endif
                                    </td>
                                    <td class="text-secondary small">{{ $session->location ?? '-' }}</td>
                                    <td>
                                        @if ($session->status === 'holiday')
                                            <span class="badge bg-yellow-lt">Libur</span>
                                        @elseif ($session->status === 'no_activity')
                                            <span class="badge bg-secondary-lt">Tidak Ada Kegiatan</span>
                                        @elseif ($session->present_count > 0)
                                            <span class="badge bg-green-lt">{{ $session->present_count }} Hadir</span>
                                        @else
                                            <span class="badge bg-secondary-lt">Terjadwal</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">
                                        Belum ada data jadwal latihan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Aksi Cepat & Aktivitas Terbaru -->
        <div class="col-12 col-lg-4 d-flex flex-column gap-3">
            <div class="swara-card p-4">
                <h3 class="h3 fw-bold text-dark mb-3">Aksi Cepat</h3>
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('admin.attendances.index') }}" class="btn btn-swara-outline justify-content-between d-flex align-items-center py-2 px-3">
                        <span><i class="fa-solid fa-clipboard-check me-2" style="color: var(--swara-brown);"></i>Isi Absensi Latihan</span>
                        <i class="fa-solid fa-chevron-right small text-secondary"></i>
                    </a>
                    <a href="{{ route('admin.practice-sessions.create') }}" class="btn btn-swara-outline justify-content-between d-flex align-items-center py-2 px-3">
                        <span><i class="fa-regular fa-calendar-plus me-2" style="color: var(--swara-brown);"></i>Buat Jadwal Latihan</span>
                        <i class="fa-solid fa-chevron-right small text-secondary"></i>
                    </a>
                    <a href="{{ route('admin.performances.index') }}" class="btn btn-swara-outline justify-content-between d-flex align-items-center py-2 px-3">
                        <span><i class="fa-solid fa-users me-2" style="color: var(--swara-brown);"></i>Kelola Peserta Pertunjukan</span>
                        <i class="fa-solid fa-chevron-right small text-secondary"></i>
                    </a>
                    <a href="{{ route('admin.galleries.create') }}" class="btn btn-swara-outline justify-content-between d-flex align-items-center py-2 px-3">
                        <span><i class="fa-regular fa-images me-2" style="color: var(--swara-brown);"></i>Unggah Dokumentasi Galeri</span>
                        <i class="fa-solid fa-chevron-right small text-secondary"></i>
                    </a>
                </div>
            </div>

            <div class="swara-card p-4">
                <h3 class="h3 fw-bold text-dark mb-3">Aktivitas Terbaru</h3>
                <div class="text-secondary small">
                    Aktivitas pencatatan absensi, evaluasi, dan galeri akan tampil di sini setelah data mulai diisi.
                </div>
            </div>
        </div>
    </div>
@endsection
