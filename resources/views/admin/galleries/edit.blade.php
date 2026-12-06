@extends('layouts.admin')

@section('title', 'Edit Dokumentasi')
@section('breadcrumb', 'Galeri Dokumentasi › Edit')
@section('page_title', 'Edit Dokumentasi Galeri')

@section('content')
    <div class="swara-card p-4 mx-auto" style="max-width: 760px;">
        <div class="border-bottom pb-3 mb-4" style="border-color: var(--swara-border) !important;">
            <h2 class="h3 fw-bold text-dark mb-1">Edit Dokumentasi</h2>
            <p class="text-secondary small mb-0">Perbarui judul, keterangan, atau ganti foto dokumentasi.</p>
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

        <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-medium" for="title">Judul Dokumentasi</label>
                    <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $gallery->title) }}" required>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-medium" for="performance_id">Pertunjukan Terkait (Opsional)</label>
                    <select id="performance_id" name="performance_id" class="form-select">
                        <option value="">-- Tidak terkait pertunjukan --</option>
                        @foreach ($performances as $performance)
                            <option value="{{ $performance->id }}" {{ old('performance_id', $gallery->performance_id) == $performance->id ? 'selected' : '' }}>
                                {{ $performance->title }} ({{ $performance->event_date->translatedFormat('d M Y') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-medium" for="file">Ganti Foto (Opsional)</label>
                    <input type="file" id="file" name="file" class="form-control" accept="image/*">
                    <div class="form-hint">Kosongkan jika tidak ingin mengganti foto.</div>
                </div>

                <div class="col-12">
                    <label class="form-label fw-medium" for="description">Keterangan</label>
                    <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $gallery->description) }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top" style="border-color: var(--swara-border) !important;">
                <a href="{{ route('admin.galleries.index') }}" class="btn btn-swara-outline">Batal</a>
                <button type="submit" class="btn btn-swara">
                    <i class="fa-regular fa-floppy-disk"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
