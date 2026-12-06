@extends('layouts.anggota')

@section('title', 'Detail Lagu')

@section('content')
    <div class="mb-4">
        <a href="{{ route('anggota.songs.index') }}" class="btn btn-swara-outline">Kembali ke Perpustakaan</a>
    </div>

    <section class="swara-card p-4 mb-4">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <h1 class="h2 fw-bold text-dark mb-0">{{ $song->title }}</h1>
            @if ($song->difficulty)
                <span class="badge bg-yellow-lt text-yellow">{{ ['beginner' => 'Pemula', 'intermediate' => 'Menengah', 'advanced' => 'Lanjutan'][$song->difficulty] ?? $song->difficulty }}</span>
            @endif
            @if ($song->origin)
                <span class="badge bg-white text-secondary border">Asal: {{ $song->origin }}</span>
            @endif
        </div>
        @if ($song->description)
            <p class="text-secondary mb-0">{{ $song->description }}</p>
        @endif
    </section>

    <h2 class="h3 fw-semibold text-dark mb-3">Daftar Materi Lagu</h2>
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
        @forelse ($song->materials as $material)
            <div class="col">
                <article class="swara-card p-3 h-100 d-flex flex-column">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="stat-icon-box" aria-hidden="true">
                            @if ($material->material_type === 'video')
                                <i class="fa-solid fa-video"></i>
                            @elseif ($material->material_type === 'document')
                                <i class="fa-regular fa-file-lines"></i>
                            @else
                                <i class="fa-solid fa-music"></i>
                            @endif
                        </span>
                        <div>
                            <div class="text-secondary small">{{ ['notation' => 'Notasi', 'video' => 'Video', 'document' => 'Dokumen'][$material->material_type] ?? 'Materi' }}</div>
                            <h3 class="h4 fw-semibold text-dark mb-0">{{ $material->title }}</h3>
                        </div>
                    </div>
                    @if ($material->description)
                        <p class="small text-secondary mb-3">{{ $material->description }}</p>
                    @endif
                    <a href="{{ $material->url ?: $material->file_path }}" target="_blank" rel="noopener" class="btn {{ $material->material_type === 'notation' ? 'btn-swara' : 'btn-swara-outline' }} mt-auto">
                        <i class="fa-solid fa-arrow-up-right-from-square me-2" aria-hidden="true"></i>
                        {{ ['notation' => 'Buka Notasi', 'video' => 'Tonton Video', 'document' => 'Lihat Dokumen'][$material->material_type] ?? 'Buka Materi' }}
                    </a>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="swara-card p-4 text-center">
                    <p class="text-secondary mb-0">Belum ada materi untuk lagu ini.</p>
                </div>
            </div>
        @endforelse
    </div>
@endsection
