@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'CampusKhojo Admin') }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/campuskhojo-logo.jpg') }}">
    <link rel="shortcut icon" href="{{ asset('images/campuskhojo-logo.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        :root {
            --ck-primary: #133e63;
            --ck-primary-dark: #0d2f4d;
            --ck-accent: #f0b400;
            --ck-accent-soft: #fff3cd;
            --ck-text: #1f2937;
            --ck-muted: #6b7280;
        }

        body {
            font-family: 'Nunito', sans-serif;
            color: var(--ck-text);
            background:
                radial-gradient(circle at top left, rgba(240, 180, 0, 0.18), transparent 26%),
                linear-gradient(180deg, #f3f8fc 0%, #f8fafc 100%);
        }

        .app-shell {
            min-height: 100vh;
        }

        .app-sidebar {
            width: 290px;
            background: linear-gradient(180deg, #133e63 0%, #0d2f4d 100%);
            color: #fff;
        }

        .sidebar-shell {
            min-height: 100vh;
        }

        .sidebar-section-title {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255, 255, 255, 0.58);
            margin-bottom: 0.9rem;
            font-weight: 700;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            padding: 0.9rem 1rem;
            border-radius: 1rem;
            color: rgba(255, 255, 255, 0.88);
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .sidebar-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
        }

        .sidebar-link.active {
            color: #fff;
            background: linear-gradient(135deg, rgba(240, 180, 0, 0.25), rgba(255, 255, 255, 0.10));
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.08);
        }

        .sidebar-icon {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.10);
            font-weight: 800;
            color: var(--ck-accent);
        }

        .app-content {
            min-width: 0;
        }

        .mobile-topbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(19, 62, 99, 0.08);
        }

        .btn-primary {
            background-color: var(--ck-primary);
            border-color: var(--ck-primary);
        }

        .btn-primary:hover,
        .btn-primary:focus,
        .btn-primary:active {
            background-color: var(--ck-primary-dark) !important;
            border-color: var(--ck-primary-dark) !important;
        }

        .btn-outline-primary {
            color: var(--ck-primary);
            border-color: rgba(19, 62, 99, 0.35);
        }

        .btn-outline-primary:hover {
            background-color: var(--ck-primary);
            border-color: var(--ck-primary);
        }

        .page-hero-wrap {
            padding: 1.25rem 1.25rem 0;
        }

        .page-hero {
            background: linear-gradient(135deg, rgba(19, 62, 99, 0.96), rgba(35, 88, 132, 0.90));
            color: #fff;
            position: relative;
            overflow: hidden;
            border-radius: 1.5rem;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.10);
        }

        .page-hero::after {
            content: "";
            position: absolute;
            inset: auto -40px -70px auto;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(240, 180, 0, 0.22);
            filter: blur(4px);
        }

        .hero-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            font-weight: 700;
        }

        .hero-chip::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--ck-accent);
        }

        .dashboard-card {
            border: 0;
            border-radius: 1.25rem;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
        }

        .metric-card {
            border: 1px solid rgba(19, 62, 99, 0.08);
            border-radius: 1.25rem;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.06);
        }

        .metric-icon {
            width: 52px;
            height: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            background: var(--ck-accent-soft);
            color: var(--ck-primary-dark);
            font-weight: 800;
        }

        .stat-card {
            border: 1px solid rgba(19, 62, 99, 0.08);
            border-radius: 1.25rem;
            background: #fff;
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.06);
        }

        .stat-card.highlight {
            background: linear-gradient(135deg, rgba(19, 62, 99, 0.98), rgba(35, 88, 132, 0.94));
            color: #fff;
        }

        .stat-card.highlight .stat-value,
        .stat-card.highlight .text-muted,
        .stat-card.highlight p,
        .stat-card.highlight .small {
            color: rgba(255, 255, 255, 0.88) !important;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1;
            color: var(--ck-primary-dark);
        }

        .soft-panel {
            border: 1px solid rgba(19, 62, 99, 0.08);
            border-radius: 1rem;
            background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(248,250,252,0.98));
        }

        .dashboard-section-title {
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--ck-muted);
            font-weight: 800;
        }

        .action-card {
            border-radius: 1.25rem;
            border: 1px solid rgba(19, 62, 99, 0.08);
            background: #fff;
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .action-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 38px rgba(15, 23, 42, 0.08);
        }

        .action-icon {
            width: 48px;
            height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: rgba(19, 62, 99, 0.08);
            color: var(--ck-primary-dark);
            font-weight: 800;
        }

        .mini-list-item {
            border: 1px solid rgba(19, 62, 99, 0.08);
            border-radius: 1rem;
            background: rgba(255, 255, 255, 0.9);
        }

        .module-card {
            border: 1px solid rgba(19, 62, 99, 0.08);
            border-radius: 1.5rem;
            background: #fff;
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.06);
        }

        .module-stat {
            padding: 0.85rem 1rem;
            border-radius: 1rem;
            background: linear-gradient(180deg, rgba(248,250,252,0.95), rgba(241,245,249,0.98));
            border: 1px solid rgba(19, 62, 99, 0.08);
        }

        .module-stat-value {
            font-size: 1.6rem;
            font-weight: 800;
            line-height: 1;
            color: var(--ck-primary-dark);
        }

        .admin-overview {
            border: 1px solid rgba(19, 62, 99, 0.08);
            border-radius: 1.5rem;
            background: linear-gradient(180deg, rgba(255,255,255,0.96), rgba(247,250,252,0.98));
            box-shadow: 0 18px 42px rgba(15, 23, 42, 0.08);
        }

        .overview-metric {
            padding: 1rem 1.1rem;
            border-radius: 1rem;
            background: rgba(19, 62, 99, 0.04);
            border: 1px solid rgba(19, 62, 99, 0.08);
        }

        .overview-metric-label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--ck-muted);
            font-weight: 800;
            margin-bottom: 0.35rem;
        }

        .overview-metric-value {
            font-size: 1.75rem;
            line-height: 1;
            font-weight: 800;
            color: var(--ck-primary-dark);
        }

        .overview-metric-note {
            color: var(--ck-muted);
            font-size: 0.9rem;
            margin-top: 0.45rem;
        }

        .admin-section-card {
            border: 1px solid rgba(19, 62, 99, 0.08);
            border-radius: 1.4rem;
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 16px 38px rgba(15, 23, 42, 0.07);
        }

        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, rgba(19, 62, 99, 0.10), rgba(19, 62, 99, 0.02));
            margin: 1.25rem 0 1.5rem;
        }

        .compact-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
            padding: 0.95rem 0;
            border-bottom: 1px solid rgba(19, 62, 99, 0.08);
        }

        .compact-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .compact-row:first-child {
            padding-top: 0;
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
        }

        .status-dot.active {
            background: #16a34a;
        }

        .status-dot.inactive {
            background: #94a3b8;
        }

        .quick-link-tile {
            display: block;
            padding: 1rem 1.1rem;
            border-radius: 1rem;
            text-decoration: none;
            color: inherit;
            border: 1px solid rgba(19, 62, 99, 0.08);
            background: linear-gradient(180deg, rgba(255,255,255,0.96), rgba(248,250,252,0.98));
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .quick-link-tile:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.08);
            color: inherit;
        }

        .table-clean > :not(caption) > * > * {
            padding-top: 1rem;
            padding-bottom: 1rem;
        }

        @media (max-width: 991.98px) {
            .page-hero-wrap {
                padding: 1rem 1rem 0;
            }

            .page-hero {
                margin-top: 0 !important;
                border-radius: 1.25rem;
            }
        }
    </style>
</head>
<body>
    <div class="app-shell d-flex">
        <aside class="app-sidebar d-none d-lg-block flex-shrink-0">
            @include('layouts.navigation')
        </aside>

        <div class="app-content flex-grow-1">
            <div class="mobile-topbar d-lg-none sticky-top">
                <div class="container py-3 d-flex align-items-center justify-content-between">
                    <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark fw-bold">
                        <img
                            src="{{ asset('images/campuskhojo-logo.jpg') }}"
                            alt="campuskhojo logo"
                            width="38"
                            height="38"
                            class="rounded-3"
                        >
                        <span>campuskhojo</span>
                    </a>
                    <button class="btn btn-outline-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                        Menu
                    </button>
                </div>
            </div>

            <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
                <div class="offcanvas-header border-bottom border-light border-opacity-10">
                    <h5 class="offcanvas-title" id="mobileSidebarLabel">campuskhojo</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body p-0">
                    @include('layouts.navigation')
                </div>
            </div>

            @isset($header)
                <div class="page-hero-wrap">
                    <header class="page-hero py-4 mb-4">
                        <div class="container position-relative">
                            {{ $header }}
                        </div>
                    </header>
                </div>
            @endisset

            <main class="pb-5">
                {{ $slot }}
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
