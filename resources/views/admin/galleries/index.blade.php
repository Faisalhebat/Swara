@extends('layouts.admin')

@section('title', 'Galeri Dokumentasi')
@section('breadcrumb', 'Galeri Dokumentasi')
@section('page_title', 'Galeri Dokumentasi')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h2 fw-bold text-dark mb-1">Galeri Dokumentasi Kegiatan</h2>
            <p class="text-secondary mb-0">Dokumentasi foto latihan, pentas seni, dan kegiatan angklung sekolah.</p>
        </div>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-swara">
            <i class="fa-solid fa-cloud-arrow-up"></i>Unggah Dokumentasi
        </a>
    </div>

    <div class="swara-card p-3 mb-4">
        <form action="{{ route('admin.galleries.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-9">
                <div class="input-icon">
                    <span class="input-icon-addon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input type="text" name="search" class="form-control" placeholder="Cari judul atau keterangan dokumentasi..." value="{{ $search }}">
                </div>
            </div>
            <div class="col-12 col-md-3 d-flex justify-content-md-end">
                <button type="submit" class="btn btn-swara-outline w-100 w-md-auto">Cari</button>
            </div>
        </form>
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
                            <h3 class="h4 fw-bold text-dark mb-1">{{ $gallery->title }}</h3>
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
                        <div class="d-flex align-items-center justify-content-between gap-2 pt-2 border-top" style="border-color: var(--swara-border) !important;">
                            <a href="{{ route('admin.galleries.show', $gallery) }}" class="btn btn-sm btn-swara-outline">Detail</a>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-sm btn-swara-edit">
                                    <i class="fa-regular fa-pen-to-square"></i>Edit
                                </a>
                                <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" onsubmit="return confirm('Hapus dokumentasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-swara-delete">
                                        <i class="fa-regular fa-trash-can"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="swara-card p-5 text-center text-secondary">
                    Belum ada dokumentasi galeri yang diunggah.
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
