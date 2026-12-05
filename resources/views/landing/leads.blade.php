<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquiries &amp; Subscribers — SMS Academy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>
<header class="navbar">
    <div class="container navbar-inner">
        <a href="{{ route('landing.home') }}" class="brand">
            <span class="brand-mark">S</span>
            <span>SMS Academy <span class="brand-sub">Inquiries Console</span></span>
        </a>
        <div class="nav-actions">
            <a href="{{ route('landing.home') }}" class="btn btn-secondary">← Back to Landing Page</a>
        </div>
    </div>
</header>

<main class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">MySQL Persistence</span>
            <h2>Demo Inquiries &amp; Subscribers</h2>
            <p>Live records saved in <code>demo_requests</code> and <code>newsletter_subscribers</code>.</p>
        </div>

        @if (session('status_updated'))
            <div class="alert alert-success">{{ session('status_updated') }}</div>
        @endif

        <div class="rbac-wrap" style="margin-bottom: 32px;">
            <div class="table-scroll">
                <table class="rbac-table">
                    <thead>
                        <tr>
                            <th>Ref</th>
                            <th>Institution &amp; Contact</th>
                            <th>Province / Size</th>
                            <th>Plan</th>
                            <th>Status</th>
                            <th>Submitted</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($demoRequests as $lead)
                            <tr>
                                <td style="font-family: var(--font-mono);">SMS-{{ str_pad((string) $lead->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td style="text-align:left;">
                                    <strong>{{ $lead->school_name }}</strong><br>
                                    <span style="color:var(--ink-500); font-size:0.84rem;">{{ $lead->full_name }} • {{ $lead->email }} @if($lead->phone) • {{ $lead->phone }} @endif</span>
                                    @if ($lead->message)
                                        <div style="font-size:0.82rem; color:var(--ink-700); margin-top:4px;">{{ $lead->message }}</div>
                                    @endif
                                </td>
                                <td>{{ $lead->province ?? '—' }}<br><span style="font-size:0.78rem; color:var(--ink-500);">{{ $lead->student_count_range ?? '—' }}</span></td>
                                <td>{{ $lead->interested_plan ?? '—' }}</td>
                                <td>
                                    <form action="{{ route('landing.leads.status', $lead) }}" method="POST" style="display:inline-flex; gap:6px;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-control" style="min-height:36px; padding:4px 10px; font-size:0.82rem;" onchange="this.form.submit()">
                                            <option value="new" @selected($lead->status === 'new')>New</option>
                                            <option value="contacted" @selected($lead->status === 'contacted')>Contacted</option>
                                            <option value="scheduled" @selected($lead->status === 'scheduled')>Scheduled</option>
                                        </select>
                                    </form>
                                </td>
                                <td style="font-size:0.82rem; color:var(--ink-500);">{{ $lead->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding: 28px; color: var(--ink-500);">No demo requests submitted yet. Submit one from the landing page!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <h3 style="font-family:var(--font-serif); margin-bottom: 12px;">Newsletter Subscribers ({{ $subscribers->count() }})</h3>
        <div class="panel-card">
            @forelse ($subscribers as $sub)
                <span class="module-badge" style="margin: 4px; display: inline-block;">{{ $sub->email }}</span>
            @empty
                <span style="color: var(--ink-500); font-size: 0.9rem;">No newsletter subscribers yet.</span>
            @endforelse
        </div>
    </div>
</main>
</body>
</html>
