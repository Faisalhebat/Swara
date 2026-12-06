@extends('layouts.admin')

@section('title', 'Unggah Dokumentasi')
@section('breadcrumb', 'Galeri Dokumentasi › Unggah')
@section('page_title', 'Unggah Dokumentasi Galeri')

@section('content')
    <div class="swara-card p-4 mx-auto" style="max-width: 760px;">
        <div class="border-bottom pb-3 mb-4" style="border-color: var(--swara-border) !important;">
            <h2 class="h3 fw-bold text-dark mb-1">Form Dokumentasi Baru</h2>
            <p class="text-secondary small mb-0">Unggah foto kegiatan dan hubungkan dengan pertunjukan jika diperlukan.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-medium" for="title">Judul Dokumentasi</label>
                    <input type="text" id="title" name="title" class="form-control" placeholder="Contoh: Penampilan Pentas Seni 2026" value="{{ old('title') }}" required>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-medium" for="performance_id">Pertunjukan Terkait (Opsional)</label>
                    <select id="performance_id" name="performance_id" class="form-select">
                        <option value="">-- Tidak terkait pertunjukan --</option>
                        @foreach ($performances as $performance)
                            <option value="{{ $performance->id }}" {{ old('performance_id') == $performance->id ? 'selected' : '' }}>
                                {{ $performance->title }} ({{ $performance->event_date->translatedFormat('d M Y') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-medium" for="file">File Foto</label>
                    <input type="file" id="file" name="file" class="form-control" accept="image/*" required>
                    <div class="form-hint">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</div>
                </div>

                <div class="col-12">
                    <label class="form-label fw-medium" for="description">Keterangan</label>
                    <textarea id="description" name="description" rows="3" class="form-control" placeholder="Deskripsi singkat dokumentasi...">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top" style="border-color: var(--swara-border) !important;">
                <a href="{{ route('admin.galleries.index') }}" class="btn btn-swara-outline">Batal</a>
                <button type="submit" class="btn btn-swara">
                    <i class="fa-solid fa-cloud-arrow-up"></i>Simpan Dokumentasi
                </button>
            </div>
        </form>
    </div>
@endsection
