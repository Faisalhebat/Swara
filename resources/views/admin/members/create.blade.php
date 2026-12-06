@extends('layouts.admin')

@section('title', 'Tambah Anggota')
@section('breadcrumb', 'Data Anggota > Tambah Anggota')
@section('page_title', 'Form Anggota dan Akun')

@section('content')
    <div class="mx-auto" style="max-width: 780px;">
        <div class="swara-card p-4">
            <div class="pb-3 mb-4 border-bottom" style="border-color: var(--swara-border) !important;">
                <h2 class="h3 fw-bold text-dark mb-1">Tambah Anggota &amp; Akun Baru</h2>
                <p class="text-secondary small mb-0">
                    Akun Anggota maupun Pengurus dibuat langsung oleh Admin atau Pembina.
                </p>
            </div>

            <form action="{{ route('admin.members.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-medium" for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Contoh: Nadia Kusuma"
                        value="{{ old('name') }}"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-medium" for="email">Email Sekolah</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="nama@sekolah.sch.id"
                            value="{{ old('email') }}"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-medium" for="password">Kata Sandi Awal</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Minimal 8 karakter"
                            required
                        >
                        <div class="form-hint">Diisi saat pembuatan akun baru.</div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-medium" for="role">Role Akun</label>
                        <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="anggota" {{ old('role', 'anggota') === 'anggota' ? 'selected' : '' }}>Anggota</option>
                            <option value="pengurus" {{ old('role') === 'pengurus' ? 'selected' : '' }}>Pengurus</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-medium" for="student_number">Nomor Induk Siswa (NIS)</label>
                        <input
                            type="text"
                            id="student_number"
                            name="student_number"
                            class="form-control @error('student_number') is-invalid @enderror"
                            placeholder="Contoh: 20241008"
                            value="{{ old('student_number') }}"
                        >
                        @error('student_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-medium" for="class">Kelas</label>
                        <select id="class" name="class" class="form-select @error('class') is-invalid @enderror">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach (['PPLG', 'DKV', 'TKJ', 'PMN', 'HTL', 'KLN', 'MPLB'] as $kelas)
                                <option value="{{ $kelas }}" {{ old('class') === $kelas ? 'selected' : '' }}>{{ $kelas }}</option>
                            @endforeach
                        </select>
                        @error('class')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-medium" for="group_id">Kelompok Angklung</label>
                        <select id="group_id" name="group_id" class="form-select @error('group_id') is-invalid @enderror" required>
                            <option value="">Pilih kelompok...</option>
                            @foreach ($groups as $group)
                                <option value="{{ $group->id }}" {{ old('group_id') == $group->id ? 'selected' : '' }}>
                                    {{ $group->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('group_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-medium" for="membership_status">Status Keanggotaan</label>
                        <select id="membership_status" name="membership_status" class="form-select @error('membership_status') is-invalid @enderror" required>
                            <option value="active" {{ old('membership_status', 'active') === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('membership_status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                        @error('membership_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="pt-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--swara-border) !important;">
                    <a href="{{ route('admin.members.index') }}" class="btn btn-swara-outline">Batal</a>
                    <button type="submit" class="btn btn-swara">
                        <i class="fa-regular fa-floppy-disk me-2"></i>Simpan Anggota
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
