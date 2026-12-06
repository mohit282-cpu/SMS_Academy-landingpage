<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Sign In — SMS Academy</title>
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
            --border-strong: rgba(35, 32, 28, 0.22);
            --terracotta: var(--dn-brand);
            --terracotta-soft: rgba(184, 67, 35, 0.14);
            --surface: rgba(255, 253, 249, 0.90);
            --font-serif: var(--font-display);
            --shadow-card: 0 24px 54px rgba(28, 56, 59, 0.12);
        }
        .btn-primary {
            background: var(--dn-brand);
            color: #FAF8F4;
            border: 1px solid rgba(155, 54, 27, 0.45);
            box-shadow: 0 8px 20px rgba(184, 67, 35, 0.22);
        }
        .btn-primary:hover {
            background: var(--dn-brand-hover);
            color: #FAF8F4;
        }
        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-cream);
        }
        .auth-card {
            background: var(--surface);
            border: 1px solid var(--border-warm);
            border-radius: var(--radius-lg);
            padding: 44px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: var(--shadow-card);
        }
        .auth-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 26px;
        }
        .auth-brand .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--forest-800) 0%, #2C5357 100%);
            color: var(--bg-cream);
            display: grid;
            place-items: center;
            font-family: var(--font-serif);
            font-weight: 700;
            font-size: 0.95rem;
        }
        .auth-brand .brand-text {
            font-family: var(--font-serif);
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--ink-900);
            letter-spacing: -0.02em;
        }
        .auth-brand .brand-sub {
            font-size: 0.72rem;
            font-weight: 500;
            color: var(--ink-500);
            display: block;
            margin-top: 2px;
        }
        .auth-header h2 {
            font-family: var(--font-serif);
            font-weight: 600;
            font-size: 1.5rem;
            margin: 0 0 6px;
            color: var(--ink-900);
        }
        .auth-header p {
            margin: 0;
            font-size: 0.92rem;
            color: var(--ink-700);
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 16px;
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
        .remember-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            font-size: 0.88rem;
            color: var(--ink-700);
        }
        .remember-row input {
            width: 18px;
            height: 18px;
            accent-color: var(--forest-800);
        }
        .actions {
            display: flex;
            gap: 10px;
            margin-top: 8px;
        }
        .footer-link {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--border-warm);
            text-align: center;
            font-size: 0.88rem;
            color: var(--ink-700);
        }
        .footer-link a {
            color: var(--forest-800);
            font-weight: 600;
        }
        .footer-link a:hover {
            color: var(--terracotta);
        }
        @media (max-width: 480px) {
            .auth-card {
                padding: 32px 24px;
                margin: 0 16px;
            }
        }
    </style>
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-brand">
            <span class="brand-mark">S</span>
            <div>
                <span class="brand-text">SMS Academy</span>
                <span class="brand-sub">Admin Console</span>
            </div>
        </div>

        <div class="auth-header">
            <h2>Sign In</h2>
            <p>Access the school management admin console.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('logged_out'))
            <div class="alert alert-success">{{ session('logged_out') }}</div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required value="{{ old('email') }}" placeholder="admin@smsacademy.edu.np">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
            </div>
            <div class="remember-row">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Remember me</label>
            </div>
            <div class="actions">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Sign In</button>
            </div>
        </form>

        <div class="footer-link">
            <a href="{{ route('landing.home') }}">← Back to Landing Page</a>
        </div>
    </div>
</div>
</body>
</html>