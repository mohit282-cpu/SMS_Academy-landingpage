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
        .admin-nav {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(250, 247, 242, 0.92);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border-warm);
        }
        .admin-nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 76px;
            gap: 20px;
        }
        .admin-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 1.15rem;
            letter-spacing: -0.02em;
            color: var(--ink-900);
        }
        .admin-brand .brand-mark {
            width: 40px;
            height: 40px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--forest-800) 0%, #2C5357 100%);
            color: var(--bg-cream);
            display: grid;
            place-items: center;
            font-family: var(--font-serif);
            font-weight: 700;
            font-size: 1.05rem;
        }
        .admin-brand .brand-sub {
            font-size: 0.72rem;
            font-weight: 500;
            color: var(--ink-500);
            display: block;
        }
        .admin-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section {
            padding: 40px 0;
        }
        .section-header {
            max-width: 900px;
            margin-bottom: 28px;
        }
        .section-tag {
            display: inline-block;
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--terracotta);
            margin-bottom: 10px;
        }
        .section-header h2 {
            margin: 0 0 10px;
            font-family: var(--font-serif);
            font-weight: 600;
            font-size: clamp(1.75rem, 3vw, 2.4rem);
            letter-spacing: -0.02em;
            line-height: 1.16;
            color: var(--ink-900);
        }
        .section-header p {
            margin: 0;
            color: var(--ink-700);
            font-size: 1.02rem;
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
            border: 1px solid var(--border-warm);
            border-radius: var(--radius-md);
            background: var(--surface);
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.86rem;
        }
        table.data-table th, table.data-table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid var(--border-warm);
        }
        table.data-table thead th {
            background: var(--forest-800);
            color: var(--bg-cream);
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
        }
        table.data-table tbody tr:last-child td {
            border-bottom: none;
        }
        table.data-table tbody tr:hover {
            background: var(--surface-raised);
        }
        .form-card {
            background: var(--surface);
            border: 1px solid var(--border-warm);
            border-radius: var(--radius-md);
            padding: 28px;
            box-shadow: var(--shadow-soft);
            max-width: 700px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 18px;
        }
        .form-group label {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--ink-700);
        }
        .form-control {
            width: 100%;
            min-height: 44px;
            padding: 10px 14px;
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 0.92rem;
            color: var(--ink-900);
            background: var(--bg-cream);
        }
        .form-control:focus {
            outline: none;
            border-color: var(--terracotta);
            background: var(--surface);
            box-shadow: 0 0 0 3px var(--terracotta-soft);
        }
        textarea.form-control {
            min-height: 140px;
            resize: vertical;
        }
        .help {
            font-size: 0.78rem;
            color: var(--ink-500);
            margin-top: 4px;
        }
        .checkbox-row {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.88rem;
            color: var(--ink-700);
            margin-bottom: 18px;
        }
        .btn-delete {
            background: transparent;
            color: var(--danger-text);
            border: 1px solid var(--danger-text);
            border-radius: var(--radius-sm);
            padding: 6px 12px;
            font-size: 0.82rem;
            cursor: pointer;
        }
        .btn-delete:hover {
            background: var(--danger-text);
            color: var(--surface);
        }
        .badge-pill {
            display: inline-flex;
            align-items: center;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: var(--radius-lg);
        }
        .badge-true { background: var(--sage-soft); color: var(--sage-text); }
        .badge-false { background: var(--bg-linen); color: var(--ink-500); }
        .text-center { text-align: center; }
        .text-mono { font-family: var(--font-mono); }
        .empty-state {
            padding: 40px;
            color: var(--ink-500);
            text-align: center;
        }
        .actions-cell {
            display: flex;
            gap: 6px;
        }
    </style>
    @stack('styles')
</head>
<body>
<header class="admin-nav">
    <div class="container admin-nav-inner">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            <span class="brand-mark">S</span>
            <span>SMS Academy <span class="brand-sub">Content Admin</span></span>
        </a>

        <div class="admin-actions" style="flex-wrap:wrap;">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost btn-sm">Dashboard</a>
            <a href="{{ route('admin.content.settings.edit') }}" class="btn btn-ghost btn-sm">Page Settings</a>
            <a href="{{ route('admin.content.features.index') }}" class="btn btn-ghost btn-sm">Features</a>
            <a href="{{ route('admin.content.pricing.index') }}" class="btn btn-ghost btn-sm">Pricing</a>
            <a href="{{ route('admin.content.testimonials.index') }}" class="btn btn-ghost btn-sm">Testimonials</a>
            <a href="{{ route('admin.content.faqs.index') }}" class="btn btn-ghost btn-sm">FAQs</a>
            <a href="{{ route('admin.leads') }}" class="btn btn-ghost btn-sm">Leads</a>
            <a href="{{ route('landing.home') }}" class="btn btn-ghost btn-sm">View Landing ↗</a>
            <form action="{{ route('admin.logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">Sign Out</button>
            </form>
        </div>
    </div>
</header>

<main class="section">
    <div class="container">
        @yield('header')

        @if (session('saved'))
            <div class="alert alert-success">{{ session('saved') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </div>
</main>
</body>
</html>
