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

    <div class="swara-card p-4 mx-auto mt-4" style="max-width: 860px;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom pb-3 mb-3" style="border-color: var(--swara-border) !important;">
            <div>
                <h3 class="h4 fw-bold text-dark mb-1">Tambah Foto Dokumentasi</h3>
                <p class="text-secondary small mb-0">Pilih satu atau beberapa foto sekaligus untuk ditambahkan ke dokumentasi ini.</p>
            </div>
            <span class="badge bg-light text-dark border">{{ $gallery->photos->count() }} Foto Tambahan</span>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.galleries.photos.store', $gallery) }}" method="POST" enctype="multipart/form-data" class="mb-4">
            @csrf
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-6">
                    <label class="form-label fw-medium" for="photos">Pilih Banyak Foto</label>
                    <input type="file" id="photos" name="photos[]" class="form-control" accept="image/*" multiple required>
                    <div class="form-hint">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB per foto.</div>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-medium" for="caption">Keterangan Foto (Opsional)</label>
                    <input type="text" id="caption" name="caption" class="form-control" placeholder="Contoh: Sesi latihan angklung" value="{{ old('caption') }}">
                    <div class="form-hint">Berlaku untuk foto yang diunggah kali ini.</div>
                </div>
                <div class="col-12 col-md-2 d-grid">
                    <button type="submit" class="btn btn-swara">
                        <i class="fa-solid fa-cloud-arrow-up"></i>Unggah
                    </button>
                </div>
            </div>
        </form>

        @if ($gallery->photos->isNotEmpty())
            <div class="row g-3">
                @foreach ($gallery->photos as $photo)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="border rounded-3 overflow-hidden h-100 d-flex flex-column" style="border-color: var(--swara-border) !important; background-color: var(--swara-cream-soft);">
                            <a href="{{ asset('storage/' . $photo->file_path) }}" target="_blank" class="d-block" style="height: 150px; overflow: hidden;">
                                <img src="{{ asset('storage/' . $photo->file_path) }}" alt="{{ $photo->caption ?: $gallery->title }}" class="w-100 h-100" style="object-fit: cover;">
                            </a>
                            <div class="p-2 bg-white d-flex flex-column flex-grow-1 justify-content-between gap-2">
                                @if ($photo->caption)
                                    <div class="small text-secondary text-truncate" title="{{ $photo->caption }}">{{ $photo->caption }}</div>
                                @else
                                    <div class="small text-muted">Foto #{{ $loop->iteration }}</div>
                                @endif
                                <form action="{{ route('admin.galleries.photos.destroy', [$gallery, $photo]) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-swara-delete w-100">
                                        <i class="fa-regular fa-trash-can"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center text-secondary small py-4 rounded-3" style="background-color: var(--swara-cream-soft);">
                Belum ada foto tambahan. Gunakan form di atas untuk menambahkan banyak foto sekaligus.
            </div>
        @endif
    </div>
@endsection
