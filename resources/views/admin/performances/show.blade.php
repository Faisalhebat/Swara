@extends('layouts.admin')

@section('title', 'Detail Pertunjukan')
@section('breadcrumb', 'Pertunjukan / Detail')
@section('page_title', 'Detail Pertunjukan')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-3">
        <a href="{{ route('admin.performances.index') }}" class="link-secondary text-decoration-none">
            <i class="fa-solid fa-arrow-left me-2" aria-hidden="true"></i>Kembali ke Daftar Pertunjukan
        </a>
        @if (auth()->user()->role === 'admin')
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.performances.edit', $performance) }}" class="btn btn-swara-edit">
                    <i class="fa-regular fa-pen-to-square"></i>Edit Pertunjukan
                </a>
                <form action="{{ route('admin.performances.destroy', $performance) }}" method="POST" onsubmit="return confirm('Hapus pertunjukan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-swara-delete">
                        <i class="fa-regular fa-trash-can"></i>Hapus Pertunjukan
                    </button>
                </form>
            </div>
        @endif
    </div>

    <section class="swara-card p-4 mb-3" aria-labelledby="performance-title">
        <div class="d-flex flex-column flex-sm-row align-items-sm-start justify-content-between gap-2">
            <h2 id="performance-title" class="h3 fw-bold text-dark mb-0">{{ $performance->title }}</h2>
            <span class="badge {{ $performance->event_date->toDateString() < today()->toDateString() ? 'bg-secondary-lt text-secondary' : 'bg-yellow-lt text-yellow' }}">
                {{ $performance->event_date->toDateString() < today()->toDateString() ? 'Selesai' : 'Mendatang' }}
            </span>
        </div>
        <div class="d-flex flex-wrap gap-3 small text-secondary mt-2">
            <span><i class="fa-regular fa-calendar me-1" aria-hidden="true"></i>{{ $performance->event_date->translatedFormat('d M Y') }}</span>
            <span><i class="fa-solid fa-location-dot me-1" aria-hidden="true"></i>{{ $performance->location ?: 'Lokasi belum dicantumkan' }}</span>
        </div>
        @if ($performance->description)
            <div class="border-top mt-3 pt-3" style="border-color: var(--swara-border) !important;">
                <h3 class="h6 text-uppercase text-secondary mb-2">Deskripsi Pertunjukan</h3>
                <p class="text-dark mb-0">{{ $performance->description }}</p>
            </div>
        @endif
    </section>

    <div class="row g-3 mb-3 align-items-start">
        <div class="col-12 col-lg-6">
            <section class="swara-card p-4" aria-labelledby="team-result-title">
                <h2 id="team-result-title" class="h4 fw-semibold text-dark mb-3">Hasil dan Pencapaian Tim</h2>
                @if ($performance->result_name || $performance->result_description)
                    @if ($performance->result_name)
                        <p class="fw-semibold mb-2">{{ $performance->result_name }}</p>
                    @endif
                    <p class="text-secondary mb-0">{{ $performance->result_description ?: 'Belum ada uraian hasil tim.' }}</p>
                @else
                    <p class="text-secondary mb-0">Hasil tim belum dicatat.</p>
                @endif
            </section>
        </div>
        <div class="col-12 col-lg-6">
            <section class="swara-card h-100 p-4" aria-labelledby="participant-management-title">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h2 id="participant-management-title" class="h4 fw-semibold text-dark mb-1">Peserta Pertunjukan</h2>
                        <p class="text-secondary small mb-0">{{ $performance->performanceMembers->count() }} peserta terdaftar</p>
                    </div>
                </div>

                @if ($errors->has('member_id') || $errors->has('member_ids') || $errors->has('group_id'))
                    <div class="alert alert-danger" role="alert">
                        {{ $errors->first('member_ids') ?: ($errors->first('group_id') ?: $errors->first('member_id')) }}
                    </div>
                @endif

                @if (in_array(auth()->user()->role, ['admin', 'pengurus'], true))
                    @if ($availableMembers->isNotEmpty())
                        <div class="p-3 rounded-3 border mb-4" style="background-color: var(--swara-cream-soft); border-color: var(--swara-border) !important;">
                            @if ($availableGroups->isNotEmpty())
                                <form action="{{ route('admin.performances.participants.store', $performance) }}" method="POST" class="row g-2 align-items-end pb-3 mb-3 border-bottom" style="border-color: var(--swara-border) !important;">
                                    @csrf
                                    <div class="col-12 col-sm">
                                        <label for="add-group" class="form-label fw-semibold small text-uppercase text-secondary mb-1">Tambah 1 Kelompok Sekaligus</label>
                                        <select id="add-group" name="group_id" class="form-select bg-white" required>
                                            <option value="">Pilih kelompok...</option>
                                            @foreach ($availableGroups as $group)
                                                <option value="{{ $group->id }}">
                                                    {{ $group->name }} ({{ $group->available_count }} anggota)
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 col-sm-auto d-grid">
                                        <button type="submit" class="btn btn-swara-outline bg-white">
                                            <i class="fa-solid fa-users me-1"></i>Tambah Kelompok
                                        </button>
                                    </div>
                                </form>
                            @endif

                            <form action="{{ route('admin.performances.participants.store', $performance) }}" method="POST" id="multi-participant-form">
                                @csrf
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                    <label for="participant-search" class="form-label fw-semibold small text-uppercase text-secondary mb-0">
                                        Atau Pilih Anggota Manual
                                    </label>
                                    <div class="d-flex align-items-center gap-2">
                                        <span id="selected-participant-count" class="badge bg-white text-dark border">0 dipilih</span>
                                        <button type="button" id="toggle-all-participants" class="btn btn-sm btn-link text-decoration-none p-0 fw-semibold" style="color: var(--swara-brown);">
                                            Pilih Semua
                                        </button>
                                    </div>
                                </div>

                                <div class="input-icon mb-2">
                                    <span class="input-icon-addon">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                    </span>
                                    <input
                                        type="text"
                                        id="participant-search"
                                        class="form-control form-control-sm bg-white"
                                        placeholder="Cari nama, kelas, atau kelompok..."
                                    >
                                </div>

                                <div id="participant-checklist" class="bg-white border rounded-3 overflow-auto mb-3" style="max-height: 230px; border-color: var(--swara-border) !important;">
                                    @foreach ($availableMembers as $member)
                                        @php
                                            $memberName = $member->user?->name ?? 'Nama tidak tersedia';
                                            $memberGroup = $member->group?->name ?? 'Tanpa kelompok';
                                            $memberClass = $member->class ?: '';
                                            $searchText = mb_strtolower(trim($memberName . ' ' . $memberGroup . ' ' . $memberClass));
                                            $isChecked = collect(old('member_ids', []))->contains($member->id);
                                        @endphp
                                        <label
                                            class="participant-option d-flex align-items-center justify-content-between gap-2 px-3 py-2 border-bottom mb-0"
                                            data-search="{{ $searchText }}"
                                            style="cursor: pointer; border-color: var(--swara-border) !important; transition: background-color 0.15s ease;"
                                        >
                                            <span class="d-flex align-items-center gap-2 min-w-0">
                                                <input
                                                    type="checkbox"
                                                    name="member_ids[]"
                                                    value="{{ $member->id }}"
                                                    class="form-check-input participant-checkbox mt-0 flex-shrink-0"
                                                    @checked($isChecked)
                                                >
                                                <span class="text-truncate">
                                                    <span class="fw-semibold text-dark d-block" style="line-height: 1.25;">{{ $memberName }}</span>
                                                    @if ($memberClass !== '')
                                                        <span class="small text-secondary">{{ $memberClass }}</span>
                                                    @endif
                                                </span>
                                            </span>
                                            <span class="badge bg-light text-secondary border flex-shrink-0">{{ $memberGroup }}</span>
                                        </label>
                                    @endforeach
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" id="submit-participants-btn" class="btn btn-swara">
                                        <i class="fa-solid fa-user-plus me-1"></i>Tambah Peserta
                                    </button>
                                </div>
                            </form>
                        </div>
                    @else
                        <p class="text-secondary small mb-4">Semua anggota sudah terdaftar atau belum ada data anggota.</p>
                    @endif
                @endif

                <div class="table-responsive">
                    <table class="table table-vcenter mb-0">
                        <thead>
                            <tr>
                                <th>Nama Anggota</th>
                                <th>Kelas</th>
                                <th>Kelompok</th>
                                @if (auth()->user()->role === 'admin')
                                    <th>Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($performance->performanceMembers as $performanceMember)
                                <tr>
                                    <td class="fw-semibold text-dark">{{ $performanceMember->member->user?->name ?? 'Nama tidak tersedia' }}</td>
                                    <td>{{ $performanceMember->member->class ?: '-' }}</td>
                                    <td>{{ $performanceMember->member->group?->name ?? '-' }}</td>
                                    @if (auth()->user()->role === 'admin')
                                        <td>
                                            <form
                                                action="{{ route('admin.performances.participants.destroy', [$performance, $performanceMember]) }}"
                                                method="POST"
                                                onsubmit="return confirm('Hapus peserta ini dari pertunjukan?')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-swara-delete"
                                                    aria-label="Hapus peserta {{ $performanceMember->member->user?->name ?? 'ini' }}"
                                                >
                                                    <i class="fa-regular fa-trash-can"></i>Hapus
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ in_array(auth()->user()->role, ['admin', 'pengurus'], true) ? 4 : 3 }}" class="text-center text-secondary py-4">
                                        Belum ada peserta yang terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('participant-search');
            const options = Array.from(document.querySelectorAll('.participant-option'));
            const checkboxes = Array.from(document.querySelectorAll('.participant-checkbox'));
            const countBadge = document.getElementById('selected-participant-count');
            const toggleAllBtn = document.getElementById('toggle-all-participants');

            if (!options.length) return;

            function syncUI() {
                const checkedCount = checkboxes.filter(cb => cb.checked).length;
                if (countBadge) {
                    countBadge.textContent = checkedCount + ' dipilih';
                }

                options.forEach(function (option) {
                    const cb = option.querySelector('.participant-checkbox');
                    option.style.backgroundColor = cb && cb.checked ? 'var(--swara-cream-soft)' : '';
                });

                const visibleCheckboxes = options
                    .filter(opt => !opt.classList.contains('d-none'))
                    .map(opt => opt.querySelector('.participant-checkbox'))
                    .filter(Boolean);
                const allVisibleChecked = visibleCheckboxes.length > 0 && visibleCheckboxes.every(cb => cb.checked);

                if (toggleAllBtn) {
                    toggleAllBtn.textContent = allVisibleChecked ? 'Batal Pilih' : 'Pilih Semua';
                }
            }

            checkboxes.forEach(cb => cb.addEventListener('change', syncUI));

            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    const keyword = this.value.trim().toLowerCase();
                    options.forEach(function (option) {
                        const text = option.dataset.search || '';
                        const hidden = keyword !== '' && !text.includes(keyword);
                        option.classList.toggle('d-none', hidden);
                        option.classList.toggle('d-flex', !hidden);
                    });
                    syncUI();
                });
            }

            if (toggleAllBtn) {
                toggleAllBtn.addEventListener('click', function () {
                    const visibleCheckboxes = options
                        .filter(opt => !opt.classList.contains('d-none'))
                        .map(opt => opt.querySelector('.participant-checkbox'))
                        .filter(Boolean);
                    const shouldCheck = !visibleCheckboxes.every(cb => cb.checked);
                    visibleCheckboxes.forEach(cb => {
                        cb.checked = shouldCheck;
                    });
                    syncUI();
                });
            }

            syncUI();
        });
    </script>
@endsection
