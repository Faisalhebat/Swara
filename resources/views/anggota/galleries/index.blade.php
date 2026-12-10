@extends('layouts.anggota')

@section('title', 'Galeri Dokumentasi')

@section('content')
    <div class="mb-4">
        <h1 class="h2 fw-bold text-dark mb-1">Galeri Dokumentasi</h1>
        <p class="text-secondary mb-0">Dokumentasi foto kegiatan latihan dan pertunjukan angklung sekolah.</p>
    </div>

    <div class="row g-3">
        @forelse ($galleries as $gallery)
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="swara-card overflow-hidden h-100 d-flex flex-column">
                    <div class="position-relative" style="height: 200px; background-color: var(--swara-cream-soft); overflow: hidden;">
                        <img
                            src="{{ asset('storage/' . $gallery->file_path) }}"
                            alt="{{ $gallery->title }}"
                            class="w-100 h-100"
                            style="object-fit: cover;"
                        >
                        @if ($gallery->photos_count > 0)
                            <span class="badge bg-dark bg-opacity-75 position-absolute bottom-0 end-0 m-2">
                                <i class="fa-regular fa-images me-1"></i>+{{ $gallery->photos_count }} foto
                            </span>
                        @endif
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                        <div>
                            <h2 class="h4 fw-bold text-dark mb-1">{{ $gallery->title }}</h2>
                            @if ($gallery->performance)
                                <div class="text-secondary small mb-2">
                                    <i class="fa-solid fa-wand-magic-sparkles me-1" style="color: var(--swara-brown);"></i>
                                    {{ $gallery->performance->title }}
                                </div>
                            @endif
                            <p class="text-secondary small mb-3">
                                {{ \Illuminate\Support\Str::limit($gallery->description ?? 'Tidak ada keterangan.', 85) }}
                            </p>
                        </div>
                        <a href="{{ route('anggota.galleries.show', $gallery) }}" class="btn btn-sm btn-swara-outline w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="swara-card p-5 text-center text-secondary">
                    Belum ada dokumentasi galeri yang tersedia.
                </div>
            </div>
        @endforelse
    </div>

    @if ($galleries->hasPages())
        <div class="mt-4">
            {{ $galleries->links('pagination::bootstrap-5') }}
        </div>
    @endif
@endsection
