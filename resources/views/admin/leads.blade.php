<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Demo Inquiries — SMS Academy Admin</title>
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
            <span class="section-tag">Lead Management</span>
            <h2>Demo Inquiries</h2>
            <p>All demo requests saved to MySQL. Update status as you engage with each school.</p>
        </div>

        @if (session('status_updated'))
            <div class="alert alert-success">{{ session('status_updated') }}</div>
        @endif

        <div class="rbac-wrap">
            <div class="table-scroll">
                <table class="rbac-table">
                    <thead>
                        <tr>
                            <th>Ref</th>
                            <th>School &amp; Contact</th>
                            <th>Province / Size</th>
                            <th>Plan</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th style="width: 140px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($demoRequests as $lead)
                            <tr>
                                <td style="font-family: var(--font-mono); font-size:0.84rem;">SMS-{{ str_pad((string) $lead->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td style="text-align:left;">
                                    <strong style="font-size:0.88rem;">{{ $lead->school_name }}</strong><br>
                                    <span style="color:var(--ink-500); font-size:0.84rem;">{{ $lead->full_name }} • {{ $lead->email }}
                                    @if($lead->phone) • {{ $lead->phone }} @endif</span>
                                    @if ($lead->message)
                                        <div style="font-size:0.82rem; color:var(--ink-700); margin-top:4px; max-width: 300px;">{{ $lead->message }}</div>
                                    @endif
                                </td>
                                <td>{{ $lead->province ?? '—' }}<br><span style="font-size:0.78rem; color:var(--ink-500);">{{ $lead->student_count_range ?? '—' }}</span></td>
                                <td style="font-size:0.84rem;">{{ $lead->interested_plan ?? '—' }}</td>
                                <td>
                                    <form action="{{ route('admin.leads.status', $lead) }}" method="POST" style="display:inline-flex; gap:6px;">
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
                                <td style="font-family:var(--font-mono); font-size:0.82rem;">
                                    <a href="mailto:{{ $lead->email }}" class="btn btn-ghost btn-sm" style="padding: 4px 10px; min-height: auto;">Email</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding: 28px; color: var(--ink-500);">No demo requests submitted yet. Submit one from the landing page!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $demoRequests->links() }}
    </div>
</main>
</body>
</html>
