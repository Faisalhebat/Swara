@extends('layouts.anggota')

@section('title', 'Detail Dokumentasi')

@section('content')
    <div class="swara-card p-4 mx-auto" style="max-width: 860px;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h1 class="h2 fw-bold text-dark mb-1">{{ $gallery->title }}</h1>
                <div class="text-secondary small">
                    Diunggah pada {{ $gallery->created_at->translatedFormat('d F Y') }}
                    @if ($gallery->performance)
                        &bull; Pertunjukan: <strong>{{ $gallery->performance->title }}</strong>
                    @endif
                </div>
            </div>
            <a href="{{ route('anggota.galleries.index') }}" class="btn btn-swara-outline">Kembali</a>
        </div>

        <div class="rounded-3 overflow-hidden mb-3" style="background-color: var(--swara-cream-soft);">
            <img src="{{ asset('storage/' . $gallery->file_path) }}" alt="{{ $gallery->title }}" class="w-100" style="max-height: 480px; object-fit: contain;">
        </div>

        <p class="text-secondary mb-0">{{ $gallery->description ?: 'Tidak ada keterangan.' }}</p>
    </div>

    @if ($gallery->photos->isNotEmpty())
        <div class="swara-card p-4 mx-auto mt-4" style="max-width: 860px;">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3" style="border-color: var(--swara-border) !important;">
                <h2 class="h4 fw-bold text-dark mb-0">Foto Dokumentasi Lainnya</h2>
                <span class="badge bg-light text-dark border">{{ $gallery->photos->count() }} Foto</span>
            </div>
            <div class="row g-3">
                @foreach ($gallery->photos as $photo)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="border rounded-3 overflow-hidden h-100 d-flex flex-column" style="border-color: var(--swara-border) !important; background-color: var(--swara-cream-soft);">
                            <a href="{{ asset('storage/' . $photo->file_path) }}" target="_blank" class="d-block" style="height: 150px; overflow: hidden;">
                                <img src="{{ asset('storage/' . $photo->file_path) }}" alt="{{ $photo->caption ?: $gallery->title }}" class="w-100 h-100" style="object-fit: cover;">
                            </a>
                            @if ($photo->caption)
                                <div class="p-2 bg-white small text-secondary text-truncate" title="{{ $photo->caption }}">
                                    {{ $photo->caption }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection
