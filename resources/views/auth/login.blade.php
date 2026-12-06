@extends('layouts.app')

@section('title', 'Masuk')

@push('styles')
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }
        .login-wrapper {
            min-height: 100vh;
            display: flex;
        }
        .login-left {
            flex: 1;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2.5rem 3.5rem;
        }
        .login-right {
            flex: 1;
            background-color: var(--swara-cream);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .angklung-illustration-box {
            background-color: var(--swara-cream-soft);
            border-radius: 16px;
            padding: 1.75rem 2rem;
            margin-bottom: 1.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background-color: #ffffff;
            border-radius: 16px;
            border: 1px solid #e6dfd5;
            box-shadow: 0 10px 30px rgba(72, 52, 36, 0.06);
            padding: 2rem;
        }
        .login-card .brand-badge {
            width: 40px;
            height: 40px;
        }
        .btn-swara {
            padding: 0.625rem 1rem;
        }
        .input-group-flat .form-control:focus {
            box-shadow: none;
        }
        .form-control:focus {
            border-color: var(--swara-brown);
            box-shadow: 0 0 0 0.2rem rgba(111, 78, 55, 0.15);
        }
        .swara-alert-error {
            background-color: #fdf2f2;
            border: 1px solid #f5c2c7;
            color: #842029;
            border-radius: 10px;
            padding: 0.875rem 1rem;
            font-size: 0.875rem;
        }
        @media (max-width: 991.98px) {
            .login-left {
                display: none;
            }
        }
    </style>
@endpush

@section('layout')
    <div class="login-wrapper">
        <!-- Kolom Kiri (Putih) -->
        <div class="login-left">
            <div>
                <svg width="42" height="36" viewBox="0 0 42 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <rect x="2" y="10" width="4" height="24" rx="2" fill="#e5ded5"/>
                    <rect x="10" y="4" width="4" height="30" rx="2" fill="#e5ded5"/>
                    <rect x="18" y="0" width="4" height="34" rx="2" fill="#e5ded5"/>
                    <rect x="26" y="7" width="4" height="27" rx="2" fill="#e5ded5"/>
                    <rect x="34" y="14" width="4" height="20" rx="2" fill="#e5ded5"/>
                </svg>
            </div>

            <div class="mx-auto" style="max-width: 480px;">
                <div class="angklung-illustration-box">
                    <svg viewBox="0 0 420 190" class="w-100" style="max-height: 185px;" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Ilustrasi Angklung">
                        <!-- Palang Gantung -->
                        <rect x="20" y="16" width="380" height="7" rx="3.5" fill="#7c563a"/>
                        <!-- Unit Angklung 1..8 (besar ke kecil) -->
                        <g stroke="#8a6142" stroke-width="2.5">
                            <line x1="56" y1="23" x2="56" y2="38"/>
                            <rect x="36" y="38" width="40" height="132" rx="4" fill="#d9b99b" fill-opacity="0.35"/>
                            <rect x="44" y="46" width="10" height="116" rx="3" fill="#a6754e"/>
                            <rect x="58" y="64" width="10" height="98" rx="3" fill="#8f603c"/>

                            <line x1="106" y1="23" x2="106" y2="46"/>
                            <rect x="88" y="46" width="36" height="116" rx="4" fill="#d9b99b" fill-opacity="0.35"/>
                            <rect x="95" y="54" width="9" height="100" rx="3" fill="#a6754e"/>
                            <rect x="108" y="70" width="9" height="84" rx="3" fill="#8f603c"/>

                            <line x1="152" y1="23" x2="152" y2="54"/>
                            <rect x="136" y="54" width="32" height="100" rx="4" fill="#d9b99b" fill-opacity="0.35"/>
                            <rect x="142" y="62" width="8" height="84" rx="3" fill="#a6754e"/>
                            <rect x="154" y="76" width="8" height="70" rx="3" fill="#8f603c"/>

                            <line x1="194" y1="23" x2="194" y2="62"/>
                            <rect x="180" y="62" width="28" height="86" rx="4" fill="#d9b99b" fill-opacity="0.35"/>
                            <rect x="185" y="69" width="7" height="72" rx="2.5" fill="#a6754e"/>
                            <rect x="196" y="81" width="7" height="60" rx="2.5" fill="#8f603c"/>

                            <line x1="234" y1="23" x2="234" y2="68"/>
                            <rect x="221" y="68" width="26" height="74" rx="4" fill="#d9b99b" fill-opacity="0.35"/>
                            <rect x="226" y="74" width="7" height="62" rx="2.5" fill="#a6754e"/>
                            <rect x="236" y="85" width="7" height="51" rx="2.5" fill="#8f603c"/>

                            <line x1="272" y1="23" x2="272" y2="74"/>
                            <rect x="260" y="74" width="24" height="64" rx="4" fill="#d9b99b" fill-opacity="0.35"/>
                            <rect x="264" y="80" width="6" height="52" rx="2" fill="#a6754e"/>
                            <rect x="274" y="89" width="6" height="43" rx="2" fill="#8f603c"/>

                            <line x1="308" y1="23" x2="308" y2="80"/>
                            <rect x="297" y="80" width="22" height="54" rx="4" fill="#d9b99b" fill-opacity="0.35"/>
                            <rect x="301" y="85" width="6" height="44" rx="2" fill="#a6754e"/>
                            <rect x="310" y="93" width="6" height="36" rx="2" fill="#8f603c"/>

                            <line x1="342" y1="23" x2="342" y2="86"/>
                            <rect x="332" y="86" width="20" height="44" rx="4" fill="#d9b99b" fill-opacity="0.35"/>
                            <rect x="335" y="91" width="5" height="34" rx="2" fill="#a6754e"/>
                            <rect x="344" y="97" width="5" height="28" rx="2" fill="#8f603c"/>
                        </g>
                    </svg>
                </div>

                <div class="text-secondary small mb-2 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-music" style="color: var(--swara-brown);"></i>
                    <span>Ekstrakurikuler Seni Budaya Sekolah</span>
                </div>
                <h1 class="h1 fw-bold text-dark mb-3" style="line-height: 1.25;">
                    Harmoni dalam Pengelolaan Seni Budaya Angklung.
                </h1>
                <p class="text-secondary mb-0" style="line-height: 1.6;">
                    Catat kehadiran latihan, kelola jadwal dan materi lagu, pantau perkembangan kemampuan anggota, serta dokumentasikan setiap pertunjukan sekolah dalam satu ruang kerja yang rapi.
                </p>
            </div>

            <div class="text-secondary small">
                Swara &bull; Sistem Pengelolaan Seni Budaya Angklung
            </div>
        </div>

        <!-- Kolom Kanan (Krem) -->
        <div class="login-right">
            <div class="login-card">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="brand-badge">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <rect x="4" y="10" width="3" height="10" rx="1.5" fill="currentColor"/>
                            <rect x="10.5" y="4" width="3" height="16" rx="1.5" fill="currentColor"/>
                            <rect x="17" y="7" width="3" height="13" rx="1.5" fill="currentColor"/>
                        </svg>
                    </div>
                    <div>
                        <div class="fw-bold fs-3 text-dark lh-sm">Swara</div>
                        <div class="text-secondary small">Harmoni dalam Pengelolaan Seni Budaya Angklung.</div>
                    </div>
                </div>

                <h2 class="h3 fw-bold text-dark mb-1">Masuk ke Akun Anda</h2>
                <p class="text-secondary small mb-3">
                    Gunakan email dan kata sandi yang diberikan oleh Admin atau Pembina.
                </p>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="swara-alert-error d-flex align-items-start justify-content-between gap-2 mb-3" role="alert">
                        <div class="d-flex align-items-start gap-2">
                            <i class="fa-regular fa-circle-exclamation mt-1"></i>
                            <div>{{ session('error') }}</div>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="swara-alert-error d-flex align-items-start justify-content-between gap-2 mb-3" role="alert">
                        <div class="d-flex align-items-start gap-2">
                            <i class="fa-regular fa-circle-exclamation mt-1"></i>
                            <div>
                                <div class="fw-semibold">{{ $errors->first() }}</div>
                                <div class="small mt-1">Periksa kembali kredensial Anda atau hubungi Pembina jika lupa kata sandi.</div>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-sm" onclick="this.parentElement.remove()" aria-label="Tutup"></button>
                    </div>
                @endif

                <form action="{{ route('login.attempt') }}" method="POST" autocomplete="off">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-medium" for="email">Email</label>
                        <div class="input-icon">
                            <span class="input-icon-addon">
                                <i class="fa-regular fa-envelope"></i>
                            </span>
                            <input type="email" id="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="nama@sekolah.sch.id" value="{{ old('email') }}" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium" for="password">Kata Sandi</label>
                        <div class="input-group input-group-flat">
                            <span class="input-group-text bg-white border-end-0 text-secondary">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" id="password" name="password"
                                class="form-control border-start-0 border-end-0 @error('password') is-invalid @enderror"
                                placeholder="Masukkan kata sandi" required>
                            <span class="input-group-text bg-white border-start-0">
                                <a href="#" id="toggle-password" class="link-secondary" title="Lihat kata sandi" aria-label="Lihat kata sandi">
                                    <i class="fa-regular fa-eye"></i>
                                </a>
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-swara w-100">
                        <i class="fa-solid fa-arrow-right-to-bracket me-2"></i>Masuk
                    </button>
                </form>

                <div class="text-center text-secondary small mt-4 pt-3 border-top">
                    Belum memiliki akun? Hubungi Admin atau Pembina Seni Budaya Angklung sekolah untuk pembuatan akun.
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            $('#toggle-password').on('click', function (e) {
                e.preventDefault();
                const $input = $('#password');
                const $icon = $(this).find('i');
                if ($input.attr('type') === 'password') {
                    $input.attr('type', 'text');
                    $icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    $input.attr('type', 'password');
                    $icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });
        });
    </script>
@endpush
