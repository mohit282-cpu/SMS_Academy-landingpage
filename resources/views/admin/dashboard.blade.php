<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — SMS Academy</title>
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
            <a href="{{ route('landing.home') }}" class="btn btn-ghost btn-sm">← Back to Landing</a>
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
            <span class="section-tag">Admin Overview</span>
            <h2>Dashboard</h2>
            <p>Welcome back, {{ auth()->user()->name }}. Here is a quick snapshot of your school inquiries.</p>
        </div>

        @if (session('welcome_back'))
            <div class="alert alert-success">{{ session('welcome_back') }}</div>
        @endif

        <div class="grid-stats" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 32px;">
            <div class="panel-card stat-card">
                <div style="font-size:0.78rem; font-weight:600; text-transform:uppercase; letter-spacing:0.08em; color:var(--ink-500); margin-bottom:8px;">Demo Requests</div>
                <div style="font-family:var(--font-serif); font-size:2rem; font-weight:700; color:var(--ink-900);">{{ $stats['demo_requests'] }}</div>
                <div style="font-size:0.82rem; color:var(--ink-500); margin-top:6px;">Total inquiries received</div>
            </div>
            <div class="panel-card stat-card">
                <div style="font-size:0.78rem; font-weight:600; text-transform:uppercase; letter-spacing:0.08em; color:var(--ink-500); margin-bottom:8px;">New Leads</div>
                <div style="font-family:var(--font-serif); font-size:2rem; font-weight:700; color:var(--terracotta);">{{ $stats['new_leads'] }}</div>
                <div style="font-size:0.82rem; color:var(--ink-500); margin-top:6px;">Awaiting your first contact</div>
            </div>
            <div class="panel-card stat-card">
                <div style="font-size:0.78rem; font-weight:600; text-transform:uppercase; letter-spacing:0.08em; color:var(--ink-500); margin-bottom:8px;">Subscribers</div>
                <div style="font-family:var(--font-serif); font-size:2rem; font-weight:700; color:var(--forest-800);">{{ $stats['subscribers'] }}</div>
                <div style="font-size:0.82rem; color:var(--ink-500); margin-top:6px;">Newsletter subscribers</div>
            </div>
            <div class="panel-card stat-card">
                <div style="font-size:0.78rem; font-weight:600; text-transform:uppercase; letter-spacing:0.08em; color:var(--ink-500); margin-bottom:8px;">Contacted</div>
                <div style="font-family:var(--font-serif); font-size:2rem; font-weight:700; color:var(--sky-text);">{{ $stats['contacted_leads'] }}</div>
                <div style="font-size:0.82rem; color:var(--ink-500); margin-top:6px;">Leads contacted by team</div>
            </div>
        </div>

        <div class="card" style="margin-bottom:24px;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
                <div>
                    <h2 style="font-family:var(--font-display); font-size:1.25rem; margin:0;">Landing Page Content Control</h2>
                    <p style="font-size:0.86rem; color:var(--ink-500); margin:4px 0 0;">Edit every section, copy block, module, plan, story, and FAQ shown on the public site.</p>
                </div>
                <a href="{{ route('admin.content.settings.edit') }}" class="btn btn-primary btn-sm">Open Page &amp; Section Settings</a>
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:12px;">
                <a href="{{ route('admin.content.settings.edit') }}" class="btn btn-secondary" style="justify-content:flex-start;">Page &amp; Section Copy</a>
                <a href="{{ route('admin.content.features.index') }}" class="btn btn-secondary" style="justify-content:flex-start;">Feature Modules</a>
                <a href="{{ route('admin.content.pricing.index') }}" class="btn btn-secondary" style="justify-content:flex-start;">Pricing Plans</a>
                <a href="{{ route('admin.content.testimonials.index') }}" class="btn btn-secondary" style="justify-content:flex-start;">Testimonials</a>
                <a href="{{ route('admin.content.faqs.index') }}" class="btn btn-secondary" style="justify-content:flex-start;">FAQs</a>
                <a href="{{ route('admin.leads') }}" class="btn btn-secondary" style="justify-content:flex-start;">Demo Leads</a>
                <a href="{{ route('admin.subscribers') }}" class="btn btn-secondary" style="justify-content:flex-start;">Subscribers</a>
            </div>
        </div>

        <div class="grid-dash" style="display:grid; grid-template-columns: 1.15fr 0.85fr; gap: 24px;">
            <div class="rbac-wrap">
                <div style="padding: 20px 24px; border-bottom: 1px solid var(--border-warm); display:flex; justify-content:space-between; align-items:center;">
                    <h3 style="margin:0; font-family:var(--font-serif); font-size:1.2rem;">Recent Demo Inquiries</h3>
                    <a href="{{ route('admin.leads') }}" class="btn btn-ghost btn-sm">View All</a>
                </div>
                <div class="table-scroll">
                    <table class="rbac-table">
                        <thead>
                            <tr>
                                <th>Ref</th>
                                <th>School &amp; Contact</th>
                                <th>Province</th>
                                <th>Status</th>
                                <th>Submitted</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentLeads as $lead)
                                <tr>
                                    <td style="font-family:var(--font-mono); font-size:0.82rem;">SMS-{{ str_pad((string) $lead->id, 5, '0', STR_PAD_LEFT) }}</td>
                                    <td style="text-align:left;">
                                        <strong style="font-size:0.88rem;">{{ $lead->school_name }}</strong><br>
                                        <span style="color:var(--ink-500); font-size:0.82rem;">{{ $lead->full_name }} • {{ $lead->email }}</span>
                                    </td>
                                    <td style="font-size:0.82rem;">{{ $lead->province ?? '—' }}</td>
                                    <td>
                                        <span class="perm-pill @switch($lead->status) @case('new') perm-none @break @case('contacted') perm-read @break @default perm-full @endswitch">
                                            {{ ucfirst($lead->status) }}
                                        </span>
                                    </td>
                                    <td style="font-size:0.82rem; color:var(--ink-500);">{{ $lead->created_at->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding: 28px; color: var(--ink-500);">No demo inquiries yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel-card">
                <div style="padding: 20px 24px; border-bottom: 1px solid var(--border-warm);">
                    <h3 style="margin:0; font-family:var(--font-serif); font-size:1.2rem;">Recent Subscribers</h3>
                </div>
                <div style="padding: 20px 24px;">
                    @forelse ($recentSubscribers as $sub)
                        <div style="display:flex; justify-content:space-between; align-items:center; padding: 10px 0; border-bottom: 1px solid var(--border-warm); font-size:0.88rem;">
                            <span>{{ $sub->email }}</span>
                            <span style="font-family:var(--font-mono); color:var(--ink-500);">{{ $sub->subscribed_at?->diffForHumans() }}</span>
                        </div>
                    @empty
                        <span style="color: var(--ink-500); font-size: 0.9rem;">No newsletter subscribers yet.</span>
                    @endforelse
                </div>
            </div>
        </div>

        <div style="margin-top: 32px; display:flex; gap: 12px; flex-wrap: wrap;">
            <a href="{{ route('admin.leads') }}" class="btn btn-primary">Manage All Inquiries</a>
            <a href="{{ route('admin.subscribers') }}" class="btn btn-secondary">Manage Subscribers</a>
            <a href="{{ route('admin.content.features.index') }}" class="btn btn-secondary">Feature Modules</a>
            <a href="{{ route('admin.content.pricing.index') }}" class="btn btn-secondary">Pricing Plans</a>
            <a href="{{ route('admin.content.testimonials.index') }}" class="btn btn-secondary">Testimonials</a>
            <a href="{{ route('admin.content.faqs.index') }}" class="btn btn-secondary">FAQs</a>
        </div>
    </div>
</main>
</body>
</html>