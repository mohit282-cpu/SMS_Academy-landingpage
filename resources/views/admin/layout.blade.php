<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin' }} — SMS Academy Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <style>
        :root {
            --forest-800: var(--dn-navy);
            --bg-cream: var(--bg-canvas);
            --ink-900: var(--dn-ink);
            --ink-700: var(--dn-ink-2);
            --ink-500: var(--dn-muted);
            --border-warm: var(--dn-line);
            --border-subtle: var(--dn-line);
            --border-strong: rgba(35, 32, 28, 0.22);
            --terracotta: var(--dn-brand);
            --terracotta-soft: rgba(184, 67, 35, 0.14);
            --surface: rgba(255, 253, 249, 0.86);
            --surface-raised: rgba(255, 255, 255, 0.96);
            --font-serif: var(--font-display);
            --shadow-soft: 0 12px 32px rgba(28, 56, 59, 0.06);
            --shadow-card: 0 22px 48px rgba(28, 56, 59, 0.09);
            --danger-text: var(--danger-ink);
            --sage-soft: var(--success-bg);
            --sage-text: var(--success-ink);
            --sky-text: var(--read-ink);
        }

        body {
            background: var(--bg-canvas);
            color: var(--dn-ink);
            min-height: 100vh;
        }

        .admin-nav {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(253, 250, 245, 0.86);
            backdrop-filter: blur(18px) saturate(150%);
            -webkit-backdrop-filter: blur(18px) saturate(150%);
            border-bottom: 1px solid var(--dn-line);
            box-shadow: 0 4px 20px rgba(28, 56, 59, 0.05);
        }
        .admin-nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 72px;
            padding: 10px 0;
            gap: 16px;
            flex-wrap: wrap;
        }
        .admin-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 1.1rem;
            letter-spacing: -0.02em;
            color: var(--dn-ink);
            text-decoration: none;
            flex-shrink: 0;
        }
        .admin-brand .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--dn-navy) 0%, #2C5357 100%);
            color: #FAF8F4;
            display: grid;
            place-items: center;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 1.05rem;
            box-shadow: 0 6px 14px rgba(28, 56, 59, 0.18);
        }
        .admin-brand .brand-sub {
            font-size: 0.72rem;
            font-weight: 500;
            color: var(--dn-muted);
            display: block;
        }
        .admin-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        /* Unified Admin Button Variants */
        .btn-primary {
            background: var(--dn-brand);
            color: #FAF8F4;
            border: 1px solid rgba(155, 54, 27, 0.45);
            box-shadow: 0 6px 16px rgba(184, 67, 35, 0.22);
        }
        .btn-primary:hover {
            background: var(--dn-brand-hover);
            color: #FAF8F4;
        }
        .btn-secondary {
            background: rgba(255, 255, 255, 0.75);
            color: var(--dn-ink);
            border: 1px solid rgba(35, 32, 28, 0.16);
        }
        .btn-secondary:hover {
            background: #FFFFFF;
            border-color: rgba(35, 32, 28, 0.3);
        }
        .btn-ghost {
            background: transparent;
            color: var(--dn-ink-2);
            border: 1px solid transparent;
        }
        .btn-ghost:hover {
            background: rgba(28, 56, 59, 0.07);
            color: var(--dn-ink);
        }
        .btn-ghost.active {
            background: var(--dn-navy);
            color: #FAF8F4;
        }
        .btn-sm {
            min-height: 36px;
            padding: 7px 13px;
            font-size: 0.82rem;
            border-radius: 10px;
        }

        .section {
            padding: 36px 0 64px;
        }
        .admin-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }
        .admin-head h1 {
            margin: 0;
            font-family: var(--font-display);
            font-size: clamp(1.65rem, 2.6vw, 2.2rem);
            color: var(--dn-ink);
            line-height: 1.15;
        }
        .section-header {
            max-width: 900px;
            margin-bottom: 24px;
            text-align: left;
            margin-left: 0;
        }
        .section-tag {
            display: inline-block;
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--dn-brand-ink);
            margin-bottom: 6px;
        }
        .section-header h2 {
            margin: 0 0 8px;
            font-family: var(--font-display);
            font-weight: 600;
            font-size: clamp(1.7rem, 2.8vw, 2.25rem);
            letter-spacing: -0.02em;
            line-height: 1.15;
            color: var(--dn-ink);
        }
        .section-header p {
            margin: 0;
            color: var(--dn-muted);
            font-size: 0.96rem;
        }

        .panel-card,
        .card,
        .form-card {
            background: var(--surface);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(35, 32, 28, 0.12);
            border-radius: var(--radius-md);
            padding: 24px;
            box-shadow: var(--shadow-soft);
        }
        .form-card {
            max-width: 720px;
        }
        .stat-card {
            padding: 20px 22px;
        }

        .grid-dash {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 960px) {
            .grid-dash {
                grid-template-columns: 1fr;
            }
        }

        .toolbar {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .table-wrap {
            overflow-x: auto;
            border: 1px solid var(--dn-line);
            border-radius: var(--radius-md);
            background: var(--surface);
            box-shadow: var(--shadow-soft);
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.87rem;
        }
        table.data-table th, table.data-table td {
            padding: 13px 16px;
            text-align: left;
            border-bottom: 1px solid var(--dn-line);
            vertical-align: middle;
        }
        table.data-table thead th {
            background: var(--dn-navy);
            color: #FAF8F4;
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-weight: 600;
        }
        table.data-table tbody tr:last-child td {
            border-bottom: none;
        }
        table.data-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.7);
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 18px;
        }
        .form-group label {
            font-size: 0.83rem;
            font-weight: 600;
            color: var(--dn-ink-2);
        }
        .form-control {
            width: 100%;
            min-height: 44px;
            padding: 10px 14px;
            border: 1px solid var(--border-strong);
            border-radius: 12px;
            font-family: inherit;
            font-size: 0.92rem;
            color: var(--dn-ink);
            background: rgba(255, 255, 255, 0.85);
            transition: border-color 160ms ease, box-shadow 160ms ease;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--dn-brand);
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(184, 67, 35, 0.14);
        }
        textarea.form-control {
            min-height: 110px;
            resize: vertical;
        }
        .help {
            font-size: 0.78rem;
            color: var(--dn-muted);
            margin-top: 2px;
        }
        .checkbox-row {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--dn-ink-2);
            margin-bottom: 14px;
            cursor: pointer;
        }
        .checkbox-row input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--dn-brand);
            cursor: pointer;
        }
        .btn-delete {
            background: transparent;
            color: var(--danger-ink);
            border: 1px solid rgba(142, 35, 36, 0.35);
            border-radius: 10px;
            padding: 6px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-delete:hover {
            background: var(--danger-ink);
            color: #FFFFFF;
        }
        .badge-pill {
            display: inline-flex;
            align-items: center;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 9999px;
        }
        .badge-true { background: var(--success-bg); color: var(--success-ink); }
        .badge-false { background: var(--private-bg); color: var(--private-ink); }
        .text-center { text-align: center; }
        .text-mono { font-family: var(--font-mono); }
        .empty-state {
            padding: 40px;
            color: var(--dn-muted);
            text-align: center;
        }
        .actions-cell {
            display: flex;
            gap: 6px;
            align-items: center;
        }
    </style>
    @stack('styles')
</head>
<body>
<header class="admin-nav">
    <div class="container admin-nav-inner">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            <span class="brand-mark">S</span>
            <span>SMS Academy <span class="brand-sub">Content &amp; Lead Admin</span></span>
        </a>

        <nav class="admin-actions" aria-label="Admin Navigation">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost btn-sm {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.content.settings.edit') }}" class="btn btn-ghost btn-sm {{ request()->routeIs('admin.content.settings.*') ? 'active' : '' }}">Page Settings</a>
            <a href="{{ route('admin.content.features.index') }}" class="btn btn-ghost btn-sm {{ request()->routeIs('admin.content.features.*') ? 'active' : '' }}">Features</a>
            <a href="{{ route('admin.content.pricing.index') }}" class="btn btn-ghost btn-sm {{ request()->routeIs('admin.content.pricing.*') ? 'active' : '' }}">Pricing</a>
            <a href="{{ route('admin.content.testimonials.index') }}" class="btn btn-ghost btn-sm {{ request()->routeIs('admin.content.testimonials.*') ? 'active' : '' }}">Testimonials</a>
            <a href="{{ route('admin.content.faqs.index') }}" class="btn btn-ghost btn-sm {{ request()->routeIs('admin.content.faqs.*') ? 'active' : '' }}">FAQs</a>
            <a href="{{ route('admin.leads') }}" class="btn btn-ghost btn-sm {{ request()->routeIs('admin.leads*') ? 'active' : '' }}">Leads</a>
            <a href="{{ route('admin.subscribers') }}" class="btn btn-ghost btn-sm {{ request()->routeIs('admin.subscribers*') ? 'active' : '' }}">Subscribers</a>
            <a href="{{ route('landing.home') }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">View Site ↗</a>
            <form action="{{ route('admin.logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">Sign Out</button>
            </form>
        </nav>
    </div>
</header>

<main class="section">
    <div class="container">
        @yield('header')

        @if (session('saved'))
            <div class="alert alert-success" style="margin-bottom:20px;">{{ session('saved') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom:20px;">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </div>
</main>
</body>
</html>
