@extends('layouts.admin')

@section('title', 'Tambah Jadwal Latihan')
@section('breadcrumb', 'Jadwal Latihan › Form Jadwal')
@section('page_title', 'Form Jadwal Latihan')

@section('content')
    <div class="swara-card p-4 mx-auto" style="max-width: 760px;">
        <div class="border-bottom pb-3 mb-4" style="border-color: var(--swara-border) !important;">
            <h2 class="h3 fw-bold text-dark mb-1">Informasi Sesi Latihan</h2>
            <p class="text-secondary small mb-0">
                Hanya dapat dibuat atau diubah oleh Admin dan Pembina.
            </p>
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

        <form action="{{ route('admin.practice-sessions.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-medium" for="title">Judul Latihan</label>
                    <input type="text" id="title" name="title" class="form-control" placeholder="Contoh: Pemantapan Manuk Dadali" value="{{ old('title') }}" required>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label fw-medium" for="practice_date">Tanggal Latihan</label>
                    <input type="date" id="practice_date" name="practice_date" class="form-control" value="{{ old('practice_date', $defaultDate ?? '') }}" required>
                </div>

                <div class="col-6 col-md-4">
                    <label class="form-label fw-medium" for="start_time">Jam Mulai</label>
                    <input type="time" id="start_time" name="start_time" class="form-control" value="{{ old('start_time', '16:00') }}">
                </div>

                <div class="col-6 col-md-4">
                    <label class="form-label fw-medium" for="end_time">Jam Selesai</label>
                    <input type="time" id="end_time" name="end_time" class="form-control @error('end_time') is-invalid @enderror" value="{{ old('end_time', '17:30') }}">
                    @error('end_time')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-medium" for="location">Lokasi</label>
                    <input type="text" id="location" name="location" class="form-control" placeholder="Contoh: Aula Seni Sekolah" value="{{ old('location') }}">
                </div>

                <div class="col-12">
                    <label class="form-label fw-medium" for="description">Deskripsi Latihan</label>
                    <textarea id="description" name="description" rows="4" class="form-control" placeholder="Fokus latihan...">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top" style="border-color: var(--swara-border) !important;">
                <a href="{{ route('admin.practice-sessions.index') }}" class="btn btn-swara-outline">Batal</a>
                <button type="submit" class="btn btn-swara">
                    <i class="fa-regular fa-floppy-disk me-2"></i>Simpan Jadwal
                </button>
            </div>
        </form>
    </div>
@endsection
