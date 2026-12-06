@extends('layouts.anggota')

@section('title', 'Jadwal Latihan')

@section('content')
    <div class="mb-4">
        <h1 class="h2 fw-bold text-dark mb-1">Jadwal Latihan</h1>
        <p class="text-secondary mb-0">Daftar sesi latihan rutin dan persiapan pertunjukan angklung.</p>
    </div>

    <div class="swara-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-vcenter card-table mb-0">
                <thead>
                    <tr>
                        <th>Judul Latihan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Lokasi</th>
                        <th>Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sessions as $session)
                        <tr>
                            <td class="fw-semibold text-dark">{{ $session->title }}</td>
                            <td class="text-secondary">{{ $session->practice_date->translatedFormat('l, d M Y') }}</td>
                            <td class="text-secondary">
                                @if ($session->start_time)
                                    {{ substr($session->start_time, 0, 5) }}
                                    @if ($session->end_time)
                                        &ndash; {{ substr($session->end_time, 0, 5) }}
                                    @endif
                                    WIB
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-secondary">{{ $session->location ?? '-' }}</td>
                            <td class="text-secondary small">{{ $session->description ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">
                                Belum ada jadwal latihan yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($sessions->hasPages())
            <div class="p-3 border-top" style="border-color: var(--swara-border) !important;">
                {{ $sessions->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
