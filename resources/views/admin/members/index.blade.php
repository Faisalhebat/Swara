@extends('layouts.admin')

@section('title', 'Data Anggota')
@section('breadcrumb', 'Data Anggota')
@section('page_title', 'Data Anggota')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h2 fw-bold text-dark mb-1">Daftar Anggota Angklung</h2>
            <p class="text-secondary mb-0">
                Kelola data siswa anggota dan status keanggotaan aktif di seluruh kelompok.
            </p>
        </div>
        @if (in_array(auth()->user()->role, ['admin', 'pembina']))
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.members.create') }}" class="btn btn-swara">
                    <i class="fa-solid fa-user-plus me-2"></i>Tambah Anggota
                </a>
            </div>
        @endif
    </div>

    <!-- Filter & Pencarian -->
    <div class="swara-card p-3 mb-4">
        <form action="{{ route('admin.members.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-6">
                <div class="input-icon">
                    <span class="input-icon-addon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input type="text" name="search" class="form-control" placeholder="Cari nama anggota atau NIS..."
                        value="{{ $search }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="group_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Kelompok</option>
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}" {{ $groupId === $group->id ? 'selected' : '' }}>
                            {{ $group->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Tabel Data Anggota -->
    <div class="swara-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-vcenter card-table mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Anggota</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Kelompok</th>
                        <th>Status Keanggotaan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($members as $index => $member)
                        <tr>
                            <td class="text-secondary">{{ $members->firstItem() + $index }}</td>
                            <td class="fw-semibold text-dark">{{ $member->user?->name ?? '-' }}</td>
                            <td class="text-secondary">{{ $member->student_number ?? '-' }}</td>
                            <td class="text-secondary">{{ $member->class ?? '-' }}</td>
                            <td class="text-secondary">{{ $member->group?->name ?? '-' }}</td>
                            <td>
                                @if ($member->membership_status === 'active')
                                    <span class="badge bg-green-lt">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-lt">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.members.show', $member) }}" class="btn btn-sm btn-swara-outline">
                                        Detail
                                    </a>
                                    @if (in_array(auth()->user()->role, ['admin', 'pembina', 'pengurus']))
                                        <form action="{{ route('admin.members.destroy', $member) }}" method="POST" class="m-0"
                                            onsubmit="return confirm('Hapus anggota ini beserta akunnya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-swara-delete">
                                                <i class="fa-regular fa-trash-can"></i>Hapus
                                            </button>
                                        </form>
                                        <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-sm btn-swara-edit">
                                            <i class="fa-regular fa-pen-to-square"></i>Edit
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">
                                Belum ada data anggota yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($members->hasPages())
            <div class="p-3 border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2"
                style="border-color: var(--swara-border) !important;">
                <div class="text-secondary small">
                    Menampilkan {{ $members->firstItem() }}–{{ $members->lastItem() }} dari {{ $members->total() }} anggota
                </div>
                <div>
                    {{ $members->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
@endsection