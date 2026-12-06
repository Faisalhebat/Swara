<div class="swara-card p-4 mx-auto" style="max-width: 760px;">
    <div class="border-bottom pb-3 mb-4" style="border-color: var(--swara-border) !important;">
        <h2 class="h3 fw-bold text-dark mb-1">Informasi Lagu</h2>
        <p class="text-secondary small mb-0">Tambahkan lagu dan materi pendukung untuk latihan.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ $song ? route('admin.songs.update', $song) : route('admin.songs.store') }}"
        method="POST"
        enctype="multipart/form-data"
        id="song-form"
        data-loading-label="Menyimpan..."
    >
        @csrf
        @if ($song)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label fw-medium" for="title">Judul Lagu</label>
                <input id="title" type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $song?->title) }}" required maxlength="255">
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label fw-medium" for="origin">Asal Lagu</label>
                <input id="origin" type="text" name="origin" class="form-control @error('origin') is-invalid @enderror" value="{{ old('origin', $song?->origin) }}" maxlength="255">
                @error('origin')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label fw-medium" for="difficulty">Tingkat Kesulitan</label>
                <select id="difficulty" name="difficulty" class="form-select @error('difficulty') is-invalid @enderror">
                    <option value="">Pilih tingkat kesulitan</option>
                    @foreach ($difficulties as $value => $label)
                        <option value="{{ $value }}" @selected(old('difficulty', $song?->difficulty) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('difficulty')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-12">
                <label class="form-label fw-medium" for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $song?->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex align-items-center justify-content-between gap-2 border-top mt-4 pt-3" style="border-color: var(--swara-border) !important;">
            <h3 class="h4 fw-semibold mb-0">Materi Pendukung Lagu</h3>
            <button type="button" class="btn btn-sm btn-swara-outline" id="add-material">
                <i class="fa-solid fa-plus me-1" aria-hidden="true"></i>Tambah Baris Materi
            </button>
        </div>

        @php
            $oldMaterials = old('materials');
            $materialRows = is_array($oldMaterials)
                ? collect($oldMaterials)
                : ($song && $song->materials->isNotEmpty() ? $song->materials : collect([null]));
            $nextMaterialIndex = ($materialRows->keys()->max() ?? -1) + 1;
        @endphp
        <div id="material-rows" class="d-flex flex-column gap-3 mt-3">
            @foreach ($materialRows as $index => $material)
                @php
                    $materialRecord = $song?->materials->firstWhere('id', (int) data_get($material, 'id'));
                @endphp
                <section
                    class="material-row p-3 rounded-2"
                    data-material-row
                    data-original-type="{{ $materialRecord?->material_type ?? data_get($material, 'material_type', 'notation') }}"
                    data-has-existing-file="{{ $materialRecord?->file_path ? 'true' : 'false' }}"
                    data-has-existing-url="{{ $materialRecord?->url ? 'true' : 'false' }}"
                >
                    @if (data_get($material, 'id'))
                        <input type="hidden" name="materials[{{ $index }}][id]" value="{{ data_get($material, 'id') }}">
                    @endif
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <h4 class="h5 fw-semibold mb-0">Materi {{ $index + 1 }}</h4>
                        <button type="button" class="btn btn-sm btn-swara-delete" data-remove-material><i class="fa-regular fa-trash-can"></i>Hapus Baris</button>
                    </div>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-medium" for="material-title-{{ $index }}">Judul Materi</label>
                            <input id="material-title-{{ $index }}" type="text" name="materials[{{ $index }}][title]" class="form-control" value="{{ old("materials.$index.title", data_get($material, 'title')) }}" required maxlength="255">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-medium" for="material-type-{{ $index }}">Jenis Materi</label>
                            <select id="material-type-{{ $index }}" name="materials[{{ $index }}][material_type]" class="form-select" data-material-type required>
                                <option value="notation" @selected(old("materials.$index.material_type", data_get($material, 'material_type', 'notation')) === 'notation')>Notasi</option>
                                <option value="video" @selected(old("materials.$index.material_type", data_get($material, 'material_type')) === 'video')>Video</option>
                                <option value="document" @selected(old("materials.$index.material_type", data_get($material, 'material_type')) === 'document')>Dokumen</option>
                            </select>
                        </div>
                        @if ($materialRecord?->file_path)
                            <div class="col-12">
                                <p class="small text-secondary mb-0">
                                    File saat ini:
                                    <a href="{{ $materialRecord->file_path }}" target="_blank" rel="noopener">{{ basename(parse_url($materialRecord->file_path, PHP_URL_PATH)) }}</a>
                                </p>
                            </div>
                        @endif
                        <div class="col-12" data-material-file-field @if (data_get($material, 'material_type') === 'video') hidden @endif>
                            <label class="form-label fw-medium" for="material-file-{{ $index }}">Unggah File</label>
                            <input
                                id="material-file-{{ $index }}"
                                type="file"
                                name="materials[{{ $index }}][file]"
                                class="form-control @error("materials.$index.file") is-invalid @enderror"
                                accept=".pdf,.png,.jpg"
                                data-material-file
                                @disabled(data_get($material, 'material_type') === 'video')
                            >
                            @error("materials.$index.file")
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-hint">Format file yang diizinkan: PDF, PNG, atau JPG. Maksimal 20 MB per file.</div>
                        </div>
                        <div class="col-12" data-material-url-field @if (data_get($material, 'material_type') !== 'video') hidden @endif>
                            <label class="form-label fw-medium" for="material-url-{{ $index }}">URL Video</label>
                            <input
                                id="material-url-{{ $index }}"
                                type="url"
                                name="materials[{{ $index }}][url]"
                                class="form-control @error("materials.$index.url") is-invalid @enderror"
                                value="{{ old("materials.$index.url", data_get($material, 'url')) }}"
                                maxlength="255"
                                data-material-url
                                @disabled(data_get($material, 'material_type') !== 'video')
                            >
                            @error("materials.$index.url")
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-hint">Materi video menggunakan tautan HTTP atau HTTPS, bukan unggahan file.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium" for="material-description-{{ $index }}">Deskripsi Materi</label>
                            <textarea id="material-description-{{ $index }}" name="materials[{{ $index }}][description]" rows="2" class="form-control">{{ old("materials.$index.description", data_get($material, 'description')) }}</textarea>
                        </div>
                    </div>
                </section>
            @endforeach
        </div>

        <template id="material-row-template">
            <section
                class="material-row p-3 rounded-2"
                data-material-row
                data-original-type="notation"
                data-has-existing-file="false"
                data-has-existing-url="false"
            >
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                    <h4 class="h5 fw-semibold mb-0">Materi Baru</h4>
                    <button type="button" class="btn btn-sm btn-swara-delete" data-remove-material><i class="fa-regular fa-trash-can"></i>Hapus Baris</button>
                </div>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-medium" for="material-title-__INDEX__">Judul Materi</label>
                        <input id="material-title-__INDEX__" type="text" name="materials[__INDEX__][title]" class="form-control" required maxlength="255">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-medium" for="material-type-__INDEX__">Jenis Materi</label>
                        <select id="material-type-__INDEX__" name="materials[__INDEX__][material_type]" class="form-select" data-material-type required>
                            <option value="notation">Notasi</option>
                            <option value="video">Video</option>
                            <option value="document">Dokumen</option>
                        </select>
                    </div>
                    <div class="col-12" data-material-file-field>
                        <label class="form-label fw-medium" for="material-file-__INDEX__">Unggah File</label>
                        <input id="material-file-__INDEX__" type="file" name="materials[__INDEX__][file]" class="form-control" accept=".pdf,.png,.jpg" data-material-file>
                        <div class="form-hint">Format file yang diizinkan: PDF, PNG, atau JPG. Maksimal 20 MB per file.</div>
                    </div>
                    <div class="col-12" data-material-url-field hidden>
                        <label class="form-label fw-medium" for="material-url-__INDEX__">URL Video</label>
                        <input id="material-url-__INDEX__" type="url" name="materials[__INDEX__][url]" class="form-control" maxlength="255" data-material-url disabled>
                        <div class="form-hint">Materi video menggunakan tautan HTTP atau HTTPS, bukan unggahan file.</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-medium" for="material-description-__INDEX__">Deskripsi Materi</label>
                        <textarea id="material-description-__INDEX__" name="materials[__INDEX__][description]" rows="2" class="form-control"></textarea>
                    </div>
                </div>
            </section>
        </template>

        <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-2 mt-4 pt-3 border-top" style="border-color: var(--swara-border) !important;">
            <a href="{{ route('admin.songs.index') }}" class="btn btn-swara-outline">Batal</a>
            <button type="submit" class="btn btn-swara" id="save-song">
                <i class="fa-regular fa-floppy-disk me-2" aria-hidden="true"></i>Simpan Lagu
            </button>
        </div>
    </form>
</div>

<style>
    .material-row {
        background-color: var(--swara-cream-soft);
        border: 1px solid var(--swara-border);
    }
</style>

@push('scripts')
    <script>
        const materialRows = document.getElementById('material-rows');
        const materialTemplate = document.getElementById('material-row-template');
        let nextMaterialIndex = {{ $nextMaterialIndex }};

        function configureMaterialRow(row) {
            const materialType = row.querySelector('[data-material-type]').value;
            const isVideo = materialType === 'video';
            const fileInput = row.querySelector('[data-material-file]');
            const urlInput = row.querySelector('[data-material-url]');
            const hasExistingFile = row.dataset.hasExistingFile === 'true';
            const hasExistingUrl = row.dataset.hasExistingUrl === 'true';
            const isExistingMaterialType = row.dataset.originalType === materialType;
            const isLegacyVideoFile = row.dataset.originalType === 'video' && hasExistingFile && !hasExistingUrl;

            row.querySelector('[data-material-file-field]').hidden = isVideo;
            fileInput.disabled = isVideo;
            fileInput.required = !isVideo && !(isExistingMaterialType && hasExistingFile);

            row.querySelector('[data-material-url-field]').hidden = !isVideo;
            urlInput.disabled = !isVideo;
            urlInput.required = isVideo && !isLegacyVideoFile;
        }

        materialRows.querySelectorAll('[data-material-row]').forEach(configureMaterialRow);

        document.getElementById('add-material').addEventListener('click', function () {
            const html = materialTemplate.innerHTML.replace(/__INDEX__/g, String(nextMaterialIndex));
            materialRows.insertAdjacentHTML('beforeend', html);
            configureMaterialRow(materialRows.lastElementChild);
            nextMaterialIndex += 1;
        });

        materialRows.addEventListener('change', function (event) {
            if (event.target.matches('[data-material-type]')) {
                configureMaterialRow(event.target.closest('[data-material-row]'));
            }
        });

        materialRows.addEventListener('click', function (event) {
            const removeButton = event.target.closest('[data-remove-material]');

            if (removeButton) {
                removeButton.closest('[data-material-row]').remove();
            }
        });

        document.getElementById('song-form').addEventListener('submit', function () {
            const button = document.getElementById('save-song');
            button.disabled = true;
            button.textContent = 'Menyimpan...';
        });
    </script>
@endpush
