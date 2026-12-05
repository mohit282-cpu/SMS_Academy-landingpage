<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Newsletter Subscribers — SMS Academy Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>
<header class="navbar">
    <div class="container navbar-inner">
        <a href="{{ route('admin.dashboard') }}" class="brand">
            <span class="brand-mark">S</span>
            <span>SMS Academy <span class="brand-sub">Admin Console</span></span>
        </a>
        <div class="nav-actions">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost btn-sm">← Dashboard</a>
            <a href="{{ route('admin.leads') }}" class="btn btn-ghost btn-sm">Manage Inquiries</a>
            <a href="{{ route('landing.home') }}" class="btn btn-ghost btn-sm">Back to Landing</a>
            <form action="{{ route('admin.logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">Sign Out</button>
            </form>
        </div>
    </div>
</header>

<main class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Newsletter</span>
            <h2>Subscribers</h2>
            <p>All email subscribers collected from the landing page footer.</p>
        </div>

        <div class="panel-card">
            <div class="table-scroll">
                <table class="rbac-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Email Address</th>
                            <th>Source</th>
                            <th>Subscribed</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($subscribers as $sub)
                            <tr>
                                <td style="font-family:var(--font-mono); font-size:0.84rem;">{{ $sub->id }}</td>
                                <td style="text-align:left;">{{ $sub->email }}</td>
                                <td style="font-size:0.84rem;">{{ $sub->source ?? 'footer' }}</td>
                                <td style="font-size:0.82rem; color:var(--ink-500);">{{ $sub->subscribed_at?->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="padding: 28px; color: var(--ink-500);">No newsletter subscribers yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $subscribers->links() }}
    </div>
</main>
</body>
</html>
