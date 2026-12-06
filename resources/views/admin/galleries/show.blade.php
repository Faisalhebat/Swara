@extends('layouts.admin')

@section('title', 'Detail Dokumentasi')
@section('breadcrumb', 'Galeri Dokumentasi › Detail')
@section('page_title', 'Detail Dokumentasi')

@section('content')
    <div class="swara-card p-4 mx-auto" style="max-width: 860px;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h2 fw-bold text-dark mb-1">{{ $gallery->title }}</h2>
                <div class="text-secondary small">
                    Diunggah oleh {{ $gallery->uploader?->name ?? '-' }} &bull; {{ $gallery->created_at->translatedFormat('d F Y') }}
                    @if ($gallery->performance)
                        &bull; Pertunjukan: <strong>{{ $gallery->performance->title }}</strong>
                    @endif
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.galleries.index') }}" class="btn btn-swara-outline">Kembali</a>
                <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-swara-edit">
                    <i class="fa-regular fa-pen-to-square"></i>Edit
                </a>
            </div>
        </div>

        <div class="rounded-3 overflow-hidden mb-3" style="background-color: var(--swara-cream-soft);">
            <img src="{{ asset('storage/' . $gallery->file_path) }}" alt="{{ $gallery->title }}" class="w-100" style="max-height: 480px; object-fit: contain;">
        </div>

        <p class="text-secondary mb-0">{{ $gallery->description ?: 'Tidak ada keterangan.' }}</p>
    </div>
@endsection
