@extends('layouts.app')

@section('title', trim($__env->yieldContent('title', 'Dashboard Pengelola')))

@push('styles')
    <style>
        .swara-sidebar {
            width: 250px;
            background-color: #ffffff;
            border-right: 1px solid var(--swara-border);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: width 0.22s ease, transform 0.2s ease;
        }
        .swara-main {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.22s ease;
        }
        .btn-sidebar-toggle {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            border: 1px solid var(--swara-border);
            background-color: #ffffff;
            color: #5c534a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background-color 0.16s ease, color 0.16s ease, border-color 0.16s ease, transform 0.16s ease;
        }
        .btn-sidebar-toggle:hover {
            background-color: var(--swara-cream-soft);
            border-color: var(--swara-brown);
            color: var(--swara-brown);
        }
        .btn-sidebar-toggle:active {
            transform: scale(0.95);
        }
        .btn-sidebar-toggle i {
            transition: transform 0.22s ease;
        }
        @media (min-width: 992px) {
            body.sidebar-collapsed .swara-sidebar {
                width: 78px;
            }
            body.sidebar-collapsed .swara-main {
                margin-left: 78px;
            }
            body.sidebar-collapsed .swara-brand-text,
            body.sidebar-collapsed .swara-nav-link span,
            body.sidebar-collapsed .swara-user-info {
                display: none !important;
            }
            body.sidebar-collapsed .swara-sidebar-header {
                flex-direction: column;
                gap: 0.65rem;
                padding-left: 0.5rem !important;
                padding-right: 0.5rem !important;
            }
            body.sidebar-collapsed .swara-nav {
                padding: 0.75rem 0.65rem !important;
            }
            body.sidebar-collapsed .swara-nav-link {
                justify-content: center;
                padding: 0.7rem;
            }
            body.sidebar-collapsed .swara-sidebar-footer {
                flex-direction: column;
                align-items: center;
                gap: 0.6rem !important;
            }
            body.sidebar-collapsed .btn-sidebar-toggle i {
                transform: rotate(180deg);
            }
        }
        .swara-nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.9rem;
            border-radius: 10px;
            color: #4a4540;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .swara-nav-link:hover {
            background-color: var(--swara-cream-soft);
            color: var(--swara-brown);
        }
        .swara-nav-link.active {
            background-color: var(--swara-brown);
            color: #ffffff;
        }
        .swara-topbar {
            background-color: transparent;
            padding: 1.25rem 2rem 0.75rem;
        }
        .stat-icon-box {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background-color: var(--swara-cream-soft);
            color: var(--swara-brown);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        @media (max-width: 991.98px) {
            .swara-sidebar {
                transform: translateX(-100%);
                transition: transform 0.2s ease;
            }
            .swara-sidebar.show {
                transform: translateX(0);
            }
            .swara-main {
                margin-left: 0;
            }
        }
    </style>
@endpush

@section('layout')
    <script>
        if (window.innerWidth >= 992 && localStorage.getItem('swara_sidebar_collapsed') === 'true') {
            document.body.classList.add('sidebar-collapsed');
        }
    </script>

    <x-admin.sidebar />

    <!-- Main Content -->
    <div class="swara-main">
        <header class="swara-topbar d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-icon btn-white d-lg-none" id="openSidebar" aria-label="Buka menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div>
                    <div class="text-secondary small">Swara &rsaquo; @yield('breadcrumb', 'Dashboard')</div>
                    <h1 class="h2 fw-bold text-dark mb-0">@yield('page_title', 'Dashboard Pengelola')</h1>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="text-secondary small d-none d-sm-inline">Tampilan Role:</span>
                <span class="badge bg-white text-dark border px-3 py-2 text-capitalize" style="border-color: var(--swara-border) !important; border-radius: 8px;">
                    {{ auth()->user()->role }}
                </span>
            </div>
        </header>

        <main class="px-3 px-lg-4 pb-4 flex-grow-1">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            const storageKey = 'swara_sidebar_collapsed';
            const $body = $('body');

            if (localStorage.getItem(storageKey) === 'true') {
                $body.addClass('sidebar-collapsed');
            }

            const tooltipInstances = [];
            document.querySelectorAll('.swara-nav-link[data-bs-toggle="tooltip"]').forEach(function (el) {
                if (window.bootstrap && bootstrap.Tooltip) {
                    const tip = new bootstrap.Tooltip(el, { trigger: 'hover' });
                    tooltipInstances.push(tip);
                    if (!$body.hasClass('sidebar-collapsed')) {
                        tip.disable();
                    }
                }
            });

            function syncTooltips() {
                const isCollapsed = $body.hasClass('sidebar-collapsed');
                tooltipInstances.forEach(function (tip) {
                    if (isCollapsed) {
                        tip.enable();
                    } else {
                        tip.hide();
                        tip.disable();
                    }
                });
            }

            $('#toggleSidebar').on('click', function () {
                $body.toggleClass('sidebar-collapsed');
                localStorage.setItem(storageKey, $body.hasClass('sidebar-collapsed'));
                syncTooltips();
            });

            $('#openSidebar').on('click', function () {
                $('#swaraSidebar').addClass('show');
            });
            $('#closeSidebar').on('click', function () {
                $('#swaraSidebar').removeClass('show');
            });
        });
    </script>
@endpush
