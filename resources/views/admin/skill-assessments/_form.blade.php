<div class="swara-card p-4 mx-auto" style="max-width: 760px;">
    <div class="mb-3 pb-3 border-bottom" style="border-color: var(--swara-border) !important;">
        <h2 class="h3 fw-semibold text-dark mb-1">
            {{ $assessment ? 'Perbarui Evaluasi Kemampuan Anggota' : 'Catat Evaluasi Kemampuan Anggota' }}
        </h2>
        <p class="text-secondary mb-0">Nilai setiap aspek dari 1 sampai 5. Skor gabungan diisi manual dengan rentang 0 sampai 5.</p>
    </div>

    @if ($members->isEmpty())
        <div class="alert alert-warning" role="alert">Belum ada data anggota untuk dievaluasi.</div>
    @endif

    <form action="{{ $assessment ? route('admin.skill-assessments.update', $assessment) : route('admin.skill-assessments.store') }}" method="POST">
        @csrf
        @if ($assessment)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="member_id" class="form-label fw-semibold">Pilih Anggota</label>
                <select
                    id="member_id"
                    name="member_id"
                    class="form-select @error('member_id') is-invalid @enderror"
                    required
                >
                    <option value="">Pilih anggota</option>
                    @foreach ($members as $member)
                        <option
                            value="{{ $member->id }}"
                            @selected((string) old('member_id', $assessment?->member_id) === (string) $member->id)
                        >
                            {{ $member->user?->name ?? 'Nama tidak tersedia' }} — {{ $member->group?->name ?? 'Tanpa kelompok' }}
                        </option>
                    @endforeach
                </select>
                @error('member_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="assessment_date" class="form-label fw-semibold">Tanggal Evaluasi</label>
                <input
                    id="assessment_date"
                    type="date"
                    name="assessment_date"
                    class="form-control @error('assessment_date') is-invalid @enderror"
                    value="{{ old('assessment_date', $assessment?->assessment_date?->format('Y-m-d') ?? now()->toDateString()) }}"
                    required
                >
                @error('assessment_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-4">
                <label for="note_accuracy" class="form-label fw-semibold">Ketepatan Nada (1–5)</label>
                <input
                    id="note_accuracy"
                    type="number"
                    name="note_accuracy"
                    class="form-control @error('note_accuracy') is-invalid @enderror"
                    min="1"
                    max="5"
                    step="1"
                    value="{{ old('note_accuracy', $assessment?->note_accuracy) }}"
                >
                @error('note_accuracy')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-4">
                <label for="tempo" class="form-label fw-semibold">Tempo (1–5)</label>
                <input
                    id="tempo"
                    type="number"
                    name="tempo"
                    class="form-control @error('tempo') is-invalid @enderror"
                    min="1"
                    max="5"
                    step="1"
                    value="{{ old('tempo', $assessment?->tempo) }}"
                >
                @error('tempo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-4">
                <label for="teamwork" class="form-label fw-semibold">Kerja Sama (1–5)</label>
                <input
                    id="teamwork"
                    type="number"
                    name="teamwork"
                    class="form-control @error('teamwork') is-invalid @enderror"
                    min="1"
                    max="5"
                    step="1"
                    value="{{ old('teamwork', $assessment?->teamwork) }}"
                >
                @error('teamwork')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="overall_score" class="form-label fw-semibold">Skor Gabungan (0–5)</label>
                <input
                    id="overall_score"
                    type="number"
                    name="overall_score"
                    class="form-control @error('overall_score') is-invalid @enderror"
                    min="0"
                    max="5"
                    step="0.01"
                    value="{{ old('overall_score', $assessment?->overall_score) }}"
                >
                @error('overall_score')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="evaluation_notes" class="form-label fw-semibold">Catatan Evaluasi</label>
                <textarea
                    id="evaluation_notes"
                    name="evaluation_notes"
                    class="form-control @error('evaluation_notes') is-invalid @enderror"
                    rows="4"
                    placeholder="Tuliskan masukan atau catatan perkembangan anggota..."
                >{{ old('evaluation_notes', $assessment?->evaluation_notes) }}</textarea>
                @error('evaluation_notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-2 mt-4 pt-3 border-top" style="border-color: var(--swara-border) !important;">
            <a href="{{ $assessment ? route('admin.skill-assessments.show', $assessment) : route('admin.skill-assessments.index') }}" class="btn btn-swara-outline">
                Batal
            </a>
            <button type="submit" class="btn btn-swara" @disabled($members->isEmpty())>
                <i class="fa-regular fa-floppy-disk me-2" aria-hidden="true"></i>
                {{ $assessment ? 'Simpan Perubahan' : 'Simpan Evaluasi' }}
            </button>
        </div>
    </form>
</div>
