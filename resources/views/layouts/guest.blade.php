@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'CampusKhojo') }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/campuskhojo-logo.jpg') }}">
    <link rel="shortcut icon" href="{{ asset('images/campuskhojo-logo.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        :root {
            --ck-primary: #133e63;
            --ck-primary-dark: #0d2f4d;
            --ck-primary-soft: #214f79;
            --ck-accent: #f0b400;
            --ck-accent-soft: #fff3cd;
            --ck-surface: rgba(255, 255, 255, 0.96);
            --ck-text: #1f2937;
            --ck-muted: #6b7280;
            --ck-border: rgba(19, 62, 99, 0.10);
        }

        body {
            font-family: 'Nunito', sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(240, 180, 0, 0.20), transparent 24%),
                radial-gradient(circle at bottom right, rgba(19, 62, 99, 0.20), transparent 28%),
                linear-gradient(135deg, #eef4fb 0%, #f8fbff 48%, #f5f7fb 100%);
            color: var(--ck-text);
        }

        .auth-shell {
            min-height: 100vh;
            position: relative;
            padding: 2rem 0;
        }

        .auth-card {
            background: var(--ck-surface);
            border: 1px solid var(--ck-border);
            box-shadow: 0 30px 80px rgba(17, 24, 39, 0.12);
            backdrop-filter: blur(8px);
        }

        .brand-logo {
            width: 74px;
            height: 74px;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 10px 24px rgba(19, 62, 99, 0.18);
        }

        .brand-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            background: var(--ck-accent-soft);
            color: var(--ck-primary-dark);
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .brand-chip::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--ck-accent);
        }

        .brand-title {
            color: var(--ck-primary-dark);
            letter-spacing: 0.01em;
            font-family: 'Manrope', sans-serif;
        }

        .brand-subtitle {
            color: var(--ck-muted);
        }

        .auth-grid {
            min-height: calc(100vh - 4rem);
        }

        .auth-panel {
            position: relative;
            overflow: hidden;
            border-radius: 2rem;
            background: linear-gradient(145deg, rgba(19, 62, 99, 0.98), rgba(33, 79, 121, 0.94));
            color: #fff;
            box-shadow: 0 30px 80px rgba(17, 24, 39, 0.16);
        }

        .auth-panel::before {
            content: "";
            position: absolute;
            top: -60px;
            right: -40px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(240, 180, 0, 0.18);
            filter: blur(2px);
        }

        .auth-panel::after {
            content: "";
            position: absolute;
            bottom: -90px;
            left: -70px;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
        }

        .auth-panel-content,
        .auth-form-wrap {
            position: relative;
            z-index: 1;
        }

        .auth-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.55rem 1rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.10);
            color: rgba(255, 255, 255, 0.94);
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .auth-kicker::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--ck-accent);
        }

        .auth-side-title {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            line-height: 1.12;
        }

        .auth-side-copy {
            color: rgba(255, 255, 255, 0.76);
            max-width: 30rem;
            font-size: 1.02rem;
        }

        .auth-feature-list {
            display: grid;
            gap: 1rem;
        }

        .auth-feature-item {
            display: flex;
            align-items: flex-start;
            gap: 0.9rem;
            padding: 1rem 1.1rem;
            border-radius: 1.15rem;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .auth-feature-icon {
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 0.9rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(240, 180, 0, 0.18);
            color: #fff;
            font-weight: 800;
            flex-shrink: 0;
        }

        .auth-feature-title {
            font-weight: 700;
            margin-bottom: 0.15rem;
        }

        .auth-feature-text {
            color: rgba(255, 255, 255, 0.72);
            font-size: 0.95rem;
            margin: 0;
        }

        .auth-form-card {
            border-radius: 2rem;
        }

        .auth-form-wrap {
            padding: 2.25rem;
        }

        .auth-form-eyebrow {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--ck-primary-soft);
            font-weight: 800;
        }

        .auth-form-title {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            color: var(--ck-primary-dark);
        }

        .auth-form-subtitle {
            color: var(--ck-muted);
        }

        .form-label {
            font-weight: 700;
            color: var(--ck-primary-dark);
            margin-bottom: 0.55rem;
        }

        .form-control,
        .form-select {
            min-height: 3.5rem;
            border-radius: 1rem;
            border: 1px solid rgba(19, 62, 99, 0.12);
            padding: 0.9rem 1rem;
        }

        .form-control:focus {
            border-color: rgba(19, 62, 99, 0.45);
            box-shadow: 0 0 0 0.25rem rgba(19, 62, 99, 0.12);
        }

        .form-check-input:checked {
            background-color: var(--ck-primary);
            border-color: var(--ck-primary);
        }

        .btn {
            border-radius: 1rem;
            font-weight: 700;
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

        .link-primary {
            color: var(--ck-primary) !important;
        }

        .link-primary:hover {
            color: var(--ck-primary-dark) !important;
        }

        .btn-soft {
            background: rgba(19, 62, 99, 0.06);
            color: var(--ck-primary-dark);
            border: 1px solid rgba(19, 62, 99, 0.08);
        }

        .btn-soft:hover {
            background: rgba(19, 62, 99, 0.10);
            color: var(--ck-primary-dark);
        }

        .auth-footer-note {
            font-size: 0.92rem;
            color: var(--ck-muted);
        }

        .alert {
            border-radius: 1rem;
        }

        @media (max-width: 991.98px) {
            .auth-shell {
                padding: 1rem 0;
            }

            .auth-grid {
                min-height: auto;
            }

            .auth-panel,
            .auth-form-card {
                border-radius: 1.5rem;
            }

            .auth-form-wrap {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    {{ $slot }}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
