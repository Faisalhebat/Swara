@extends('layouts.admin')

@section('title', 'Edit Jadwal Latihan')
@section('breadcrumb', 'Jadwal Latihan › Edit Jadwal')
@section('page_title', 'Form Jadwal Latihan')

@section('content')
    <div class="swara-card p-4 mx-auto" style="max-width: 760px;">
        <div class="border-bottom pb-3 mb-4" style="border-color: var(--swara-border) !important;">
            <h2 class="h3 fw-bold text-dark mb-1">Edit Informasi Sesi Latihan</h2>
            <p class="text-secondary small mb-0">
                Perbarui jadwal latihan yang sudah terdaftar.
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

        <form action="{{ route('admin.practice-sessions.update', $practiceSession) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-medium" for="title">Judul Latihan</label>
                    <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $practiceSession->title) }}" required>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label fw-medium" for="practice_date">Tanggal Latihan</label>
                    <input type="date" id="practice_date" name="practice_date" class="form-control" value="{{ old('practice_date', $practiceSession->practice_date->format('Y-m-d')) }}" required>
                </div>

                <div class="col-6 col-md-4">
                    <label class="form-label fw-medium" for="start_time">Jam Mulai</label>
                    <input type="time" id="start_time" name="start_time" class="form-control" value="{{ old('start_time', $practiceSession->start_time ? substr($practiceSession->start_time, 0, 5) : '') }}">
                </div>

                <div class="col-6 col-md-4">
                    <label class="form-label fw-medium" for="end_time">Jam Selesai</label>
                    <input type="time" id="end_time" name="end_time" class="form-control @error('end_time') is-invalid @enderror" value="{{ old('end_time', $practiceSession->end_time ? substr($practiceSession->end_time, 0, 5) : '') }}">
                    @error('end_time')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-medium" for="location">Lokasi</label>
                    <input type="text" id="location" name="location" class="form-control" value="{{ old('location', $practiceSession->location) }}">
                </div>

                <div class="col-12">
                    <label class="form-label fw-medium" for="description">Deskripsi Latihan</label>
                    <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $practiceSession->description) }}</textarea>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 pt-3 border-top" style="border-color: var(--swara-border) !important;">
                <button type="submit" form="delete-practice-session-form" class="btn btn-swara-delete">
                    <i class="fa-regular fa-trash-can me-2"></i>Hapus Jadwal
                </button>
                <div class="d-flex gap-2 ms-auto">
                    <a href="{{ route('admin.practice-sessions.index') }}" class="btn btn-swara-outline">Batal</a>
                    <button type="submit" class="btn btn-swara">
                        <i class="fa-regular fa-floppy-disk me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>

        <form id="delete-practice-session-form" action="{{ route('admin.practice-sessions.destroy', $practiceSession) }}" method="POST" class="d-none" onsubmit="return confirm('Hapus jadwal latihan ini?')">
            @csrf
            @method('DELETE')
        </form>
    </div>
@endsection
