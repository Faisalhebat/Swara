@extends('layouts.admin')

@section('title', 'Evaluasi Kemampuan')
@section('breadcrumb', 'Evaluasi Kemampuan')
@section('page_title', 'Daftar Evaluasi Kemampuan')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h2 fw-bold text-dark mb-1">Daftar Evaluasi Kemampuan</h2>
            <p class="text-secondary mb-0">Pantau perkembangan kemampuan anggota berdasarkan hasil evaluasi.</p>
        </div>
        <a href="{{ route('admin.skill-assessments.create') }}" class="btn btn-swara flex-shrink-0">
            <i class="fa-solid fa-plus me-2" aria-hidden="true"></i>Tambah Evaluasi
        </a>
    </div>

    <div class="swara-card p-3 mb-4">
        <form action="{{ route('admin.skill-assessments.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-lg-6">
                <label class="visually-hidden" for="assessment-search">Cari nama atau nomor anggota</label>
                <div class="input-icon">
                    <span class="input-icon-addon">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    </span>
                    <input
                        id="assessment-search"
                        type="search"
                        name="search"
                        class="form-control @if ($filterErrors->has('search')) is-invalid @endif"
                        placeholder="Cari nama anggota..."
                        value="{{ $search }}"
                    >
                </div>
                @if ($filterErrors->has('search'))
                    <div class="invalid-feedback d-block">{{ $filterErrors->first('search') }}</div>
                @endif
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="visually-hidden" for="assessment-group">Kelompok</label>
                <select id="assessment-group" name="group_id" class="form-select @if ($filterErrors->has('group_id')) is-invalid @endif">
                    <option value="">Semua Kelompok</option>
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}" @selected($groupId === $group->id)>{{ $group->name }}</option>
                    @endforeach
                </select>
                @if ($filterErrors->has('group_id'))
                    <div class="invalid-feedback d-block">{{ $filterErrors->first('group_id') }}</div>
                @endif
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="visually-hidden" for="assessment-date-filter">Tanggal evaluasi</label>
                <input
                    id="assessment-date-filter"
                    type="date"
                    name="assessment_date"
                    class="form-control @if ($filterErrors->has('assessment_date')) is-invalid @endif"
                    value="{{ $assessmentDate }}"
                >
                @if ($filterErrors->has('assessment_date'))
                    <div class="invalid-feedback d-block">{{ $filterErrors->first('assessment_date') }}</div>
                @endif
            </div>
            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="{{ route('admin.skill-assessments.index') }}" class="btn btn-swara-outline">Reset</a>
                <button type="submit" class="btn btn-swara-outline">Filter</button>
            </div>
        </form>
    </div>

    <div class="swara-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-vcenter card-table mb-0">
                <thead>
                    <tr>
                        <th>Nama Anggota</th>
                        <th>Kelompok</th>
                        <th>Tanggal Evaluasi</th>
                        <th>Ketepatan Nada</th>
                        <th>Tempo</th>
                        <th>Kerja Sama</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($assessments as $assessment)
                        <tr>
                            <td class="fw-semibold text-dark">{{ $assessment->member->user?->name ?? 'Nama tidak tersedia' }}</td>
                            <td class="text-secondary">{{ $assessment->member->group?->name ?? '-' }}</td>
                            <td class="text-secondary">{{ $assessment->assessment_date->translatedFormat('d M Y') }}</td>
                            <td>{{ $assessment->note_accuracy === null ? '-' : $assessment->note_accuracy.'/5' }}</td>
                            <td>{{ $assessment->tempo === null ? '-' : $assessment->tempo.'/5' }}</td>
                            <td>{{ $assessment->teamwork === null ? '-' : $assessment->teamwork.'/5' }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.skill-assessments.show', $assessment) }}" class="btn btn-sm btn-swara-outline">
                                    Riwayat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">
                                Belum ada evaluasi yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($assessments->hasPages())
            <div class="p-3 border-top" style="border-color: var(--swara-border) !important;">
                {{ $assessments->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
