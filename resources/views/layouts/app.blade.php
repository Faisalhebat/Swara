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
    </style>
    @stack('styles')
</head>
<body class="@yield('body_class')">
    @yield('layout')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js"></script>
    @stack('scripts')
</body>
</html>
