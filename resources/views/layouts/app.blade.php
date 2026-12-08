<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Swara') — Swara</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/pp.png') }}">
    <style>
        :root {
            --swara-brown: #6f4e37;
            --swara-brown-dark: #583d2b;
            --swara-cream: #f5f0e8;
            --swara-cream-soft: #f8f4ec;
            --swara-border: #e8e1d7;
        }
        body {
            background-color: var(--swara-cream);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        :where(a[href], button:not(:disabled), select:not(:disabled), input[type="file"]:not(:disabled), input[type="checkbox"]:not(:disabled), input[type="radio"]:not(:disabled), label[for]) {
            cursor: pointer;
        }
        :where(button:disabled, select:disabled, input:disabled) {
            cursor: not-allowed;
        }
        :where(a[href], button, input, select, textarea):focus-visible {
            outline: 2px solid var(--swara-brown);
            outline-offset: 2px;
        }
        .brand-badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background-color: var(--swara-brown);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .swara-card {
            background-color: #ffffff;
            border: 1px solid var(--swara-border);
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(72, 52, 36, 0.03);
        }
        .btn-swara,
        .btn-swara-outline,
        .btn-swara-edit,
        .btn-swara-delete,
        .btn-swara-export {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.525rem 1rem;
            transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease, box-shadow 0.16s ease, transform 0.12s ease;
        }
        .btn-swara.btn-sm,
        .btn-swara-outline.btn-sm,
        .btn-swara-edit.btn-sm,
        .btn-swara-delete.btn-sm,
        .btn-swara-export.btn-sm {
            border-radius: 8px;
            padding: 0.35rem 0.75rem;
            font-size: 0.8125rem;
        }
        .btn-swara {
            background-color: var(--swara-brown);
            border: 1px solid var(--swara-brown);
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(111, 78, 55, 0.18);
        }
        .btn-swara:hover, .btn-swara:focus-visible {
            background-color: var(--swara-brown-dark);
            border-color: var(--swara-brown-dark);
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(111, 78, 55, 0.24);
            transform: translateY(-1px);
        }
        .btn-swara:active {
            transform: translateY(0);
            box-shadow: 0 1px 3px rgba(111, 78, 55, 0.2);
        }
        .btn-swara:disabled, .btn-swara.disabled {
            opacity: 0.55;
            pointer-events: none;
            box-shadow: none;
        }
        .btn-swara-outline {
            background-color: #ffffff;
            border: 1px solid #dfd6ca;
            color: #3a342e;
        }
        .btn-swara-outline:hover, .btn-swara-outline:focus-visible {
            background-color: var(--swara-cream-soft);
            border-color: var(--swara-brown);
            color: var(--swara-brown);
            transform: translateY(-1px);
        }
        .btn-swara-outline:active {
            transform: translateY(0);
        }
        .btn-swara-edit {
            background-color: var(--swara-cream-soft);
            border: 1px solid #e4dbcf;
            color: var(--swara-brown);
        }
        .btn-swara-edit:hover, .btn-swara-edit:focus-visible {
            background-color: #efe7da;
            border-color: var(--swara-brown);
            color: var(--swara-brown-dark);
        }
        .btn-swara-delete {
            background-color: #fdf2f2;
            border: 1px solid #f5c2c7;
            color: #b02a37;
        }
        .btn-swara-delete:hover, .btn-swara-delete:focus-visible {
            background-color: #f8d7da;
            border-color: #dc3545;
            color: #842029;
        }
        .btn-swara-export {
            background-color: #ffffff;
            border: 1px solid #dfd6ca;
            color: #4a4540;
        }
        .btn-swara-export:hover, .btn-swara-export:focus-visible {
            background-color: var(--swara-cream-soft);
            border-color: #c8bcb0;
            color: #2c2824;
        }
        .swara-toast-container {
            position: fixed;
            top: 1.25rem;
            right: 1.25rem;
            z-index: 1090;
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
            max-width: 380px;
            width: calc(100% - 2.5rem);
            pointer-events: none;
        }
        .swara-toast {
            pointer-events: auto;
            position: relative;
            overflow: hidden;
            background-color: #ffffff;
            border: 1px solid var(--swara-border);
            border-radius: 12px;
            box-shadow: 0 10px 28px rgba(44, 40, 36, 0.12);
            padding: 0.9rem 1rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            animation: swaraToastIn 0.32s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .swara-toast.hiding {
            animation: swaraToastOut 0.25s ease forwards;
        }
        .swara-toast-icon {
            font-size: 1.15rem;
            margin-top: 0.1rem;
            flex-shrink: 0;
        }
        .swara-toast--success .swara-toast-icon {
            color: #198754;
        }
        .swara-toast--error .swara-toast-icon {
            color: #dc3545;
        }
        .swara-toast-progress {
            position: absolute;
            left: 0;
            bottom: 0;
            height: 3px;
            width: 100%;
            transform-origin: left;
            animation: swaraToastProgress 4s linear forwards;
        }
        .swara-toast--success .swara-toast-progress {
            background-color: #198754;
        }
        .swara-toast--error .swara-toast-progress {
            background-color: #dc3545;
        }
        @keyframes swaraToastIn {
            from { opacity: 0; transform: translateX(110%); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes swaraToastOut {
            from { opacity: 1; transform: translateX(0); }
            to { opacity: 0; transform: translateX(110%); }
        }
        @keyframes swaraToastProgress {
            from { transform: scaleX(1); }
            to { transform: scaleX(0); }
        }
    </style>
    @stack('styles')
</head>
<body class="@yield('body_class')">
    @if (session('success') || session('error'))
        <div class="swara-toast-container" aria-live="polite" aria-atomic="true">
            @if (session('success'))
                <div class="swara-toast swara-toast--success" role="status">
                    <i class="fa-solid fa-circle-check swara-toast-icon"></i>
                    <div class="flex-grow-1 small fw-medium text-dark lh-base">{{ session('success') }}</div>
                    <button type="button" class="btn-close btn-sm swara-toast-close" aria-label="Tutup"></button>
                    <div class="swara-toast-progress"></div>
                </div>
            @endif
            @if (session('error'))
                <div class="swara-toast swara-toast--error" role="alert">
                    <i class="fa-solid fa-circle-exclamation swara-toast-icon"></i>
                    <div class="flex-grow-1 small fw-medium text-dark lh-base">{{ session('error') }}</div>
                    <button type="button" class="btn-close btn-sm swara-toast-close" aria-label="Tutup"></button>
                    <div class="swara-toast-progress"></div>
                </div>
            @endif
        </div>
    @endif

    @yield('layout')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js"></script>
    <script>
        $(function () {
            function dismissToast($toast) {
                if (!$toast.length || $toast.hasClass('hiding')) {
                    return;
                }
                $toast.addClass('hiding');
                setTimeout(function () {
                    $toast.remove();
                }, 260);
            }

            $('.swara-toast').each(function () {
                const $toast = $(this);
                setTimeout(function () {
                    dismissToast($toast);
                }, 4000);
            });

            $(document).on('click', '.swara-toast-close', function () {
                dismissToast($(this).closest('.swara-toast'));
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
