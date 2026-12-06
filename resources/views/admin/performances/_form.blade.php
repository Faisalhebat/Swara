<div class="swara-card p-4 mx-auto" style="max-width: 760px;">
    <div class="mb-3 pb-3 border-bottom" style="border-color: var(--swara-border) !important;">
        <h2 class="h3 fw-semibold text-dark mb-1">Detail Kegiatan Pertunjukan</h2>
        <p class="text-secondary mb-0">Pencapaian dicatat sebagai hasil tim, bukan nilai individu.</p>
    </div>

    <form
        action="{{ $performance ? route('admin.performances.update', $performance) : route('admin.performances.store') }}"
        method="POST"
    >
        @csrf
        @if ($performance)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-12">
                <label for="title" class="form-label fw-semibold">Judul Pertunjukan</label>
                <input
                    id="title"
                    type="text"
                    name="title"
                    class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $performance?->title) }}"
                    maxlength="255"
                    required
                >
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="event_date" class="form-label fw-semibold">Tanggal Kegiatan</label>
                <input
                    id="event_date"
                    type="date"
                    name="event_date"
                    class="form-control @error('event_date') is-invalid @enderror"
                    value="{{ old('event_date', $performance?->event_date?->format('Y-m-d') ?? now()->toDateString()) }}"
                    required
                >
                @error('event_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="location" class="form-label fw-semibold">Lokasi</label>
                <input
                    id="location"
                    type="text"
                    name="location"
                    class="form-control @error('location') is-invalid @enderror"
                    value="{{ old('location', $performance?->location) }}"
                    maxlength="255"
                >
                @error('location')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="description" class="form-label fw-semibold">Deskripsi Kegiatan</label>
                <textarea
                    id="description"
                    name="description"
                    class="form-control @error('description') is-invalid @enderror"
                    rows="4"
                    maxlength="5000"
                >{{ old('description', $performance?->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="my-4 border-top" style="border-color: var(--swara-border) !important;"></div>
        <h3 class="h4 fw-semibold text-dark mb-1">Hasil / Pencapaian Tim</h3>
        <p class="text-secondary small mb-3">Isi setelah kegiatan. Batas deskripsi hasil mengikuti kolom database, maksimal 255 karakter.</p>

        <div class="mb-3">
            <label for="result_name" class="form-label fw-semibold">Nama Hasil atau Pencapaian Tim</label>
            <input
                id="result_name"
                type="text"
                name="result_name"
                class="form-control @error('result_name') is-invalid @enderror"
                value="{{ old('result_name', $performance?->result_name) }}"
                maxlength="255"
            >
            @error('result_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="result_description" class="form-label fw-semibold">Deskripsi Hasil Tim</label>
            <textarea
                id="result_description"
                name="result_description"
                class="form-control @error('result_description') is-invalid @enderror"
                rows="4"
                maxlength="255"
            >{{ old('result_description', $performance?->result_description) }}</textarea>
            @error('result_description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-2 pt-3 border-top" style="border-color: var(--swara-border) !important;">
            <a
                href="{{ $performance ? route('admin.performances.show', $performance) : route('admin.performances.index') }}"
                class="btn btn-swara-outline"
            >
                Batal
            </a>
            <button type="submit" class="btn btn-swara">
                <i class="fa-regular fa-floppy-disk me-2" aria-hidden="true"></i>
                {{ $performance ? 'Simpan Perubahan' : 'Simpan Pertunjukan' }}
            </button>
        </div>
    </form>
</div>
