@extends('layouts.admin')

@section('title', 'Edit Anggota')
@section('breadcrumb', 'Data Anggota › Edit Anggota')
@section('page_title', 'Form Anggota dan Akun')

@section('content')
    <div class="swara-card p-4 mx-auto" style="max-width: 820px;">
        <div class="border-bottom pb-3 mb-4" style="border-color: var(--swara-border) !important;">
            <h2 class="h3 fw-bold text-dark mb-1">Edit Data Anggota &amp; Akun</h2>
            <p class="text-secondary small mb-0">
                Perbarui informasi keanggotaan, kelompok, atau status keanggotaan siswa.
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

        <form action="{{ route('admin.members.update', $member) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-medium" for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $member->user?->name) }}" required>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-medium" for="email">Email Sekolah</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $member->user?->email) }}" required>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-medium" for="password">Kata Sandi Baru (Opsional)</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                    <div class="form-hint">Minimal 8 karakter jika ingin mengganti kata sandi.</div>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-medium" for="role">Role Akun</label>
                    <select id="role" name="role" class="form-select" required>
                        <option value="anggota" {{ old('role', $member->user?->role) === 'anggota' ? 'selected' : '' }}>Anggota</option>
                        <option value="pengurus" {{ old('role', $member->user?->role) === 'pengurus' ? 'selected' : '' }}>Pengurus</option>
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-medium" for="student_number">Nomor Induk Siswa (NIS)</label>
                    <input type="text" id="student_number" name="student_number" class="form-control" value="{{ old('student_number', $member->student_number) }}">
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-medium" for="class">Kelas</label>
                    <select id="class" name="class" class="form-select">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach (['PPLG', 'DKV', 'TKJ', 'PMN', 'HTL', 'KLN', 'MPLB'] as $kelas)
                            <option value="{{ $kelas }}" {{ old('class', $member->class) === $kelas ? 'selected' : '' }}>{{ $kelas }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-medium" for="group_id">Kelompok Angklung</label>
                    <select id="group_id" name="group_id" class="form-select" required>
                        @foreach ($groups as $group)
                            <option value="{{ $group->id }}" {{ old('group_id', $member->group_id) == $group->id ? 'selected' : '' }}>
                                {{ $group->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-medium" for="membership_status">Status Keanggotaan</label>
                    <select id="membership_status" name="membership_status" class="form-select" required>
                        <option value="active" {{ old('membership_status', $member->membership_status) === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('membership_status', $member->membership_status) === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top" style="border-color: var(--swara-border) !important;">
                <a href="{{ route('admin.members.index') }}" class="btn btn-swara-outline">Batal</a>
                <button type="submit" class="btn btn-swara">
                    <i class="fa-regular fa-floppy-disk me-2"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection

