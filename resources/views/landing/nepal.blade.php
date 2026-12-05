@extends('layouts.landing')

@section('content')
<!-- RBAC MATRIX & NEPAL LOCALIZATION -->
<section class="section section-surface" id="rbac">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Respectful Boundaries</span>
            <h2>Everyone sees <em>exactly</em> what they need—nothing overwhelming</h2>
            <p>Teachers focus on their own classrooms, parents see their own children, and accountants work in calm, lock-protected ledgers.</p>
        </div>

        <div class="rbac-wrap">
            <div class="table-scroll">
                <table class="rbac-table">
                    <thead>
                        <tr>
                            <th>School Workflow</th>
                            @foreach ($rbacMatrix['roles'] as $role)
                                <th title="{{ $role['scope'] }}">{{ $role['label'] }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rbacMatrix['rows'] as $row)
                            <tr>
                                <td>{{ $row['module'] }}</td>
                                @foreach ($rbacMatrix['roles'] as $role)
                                    @php $perm = $row[$role['key']] ?? 'none'; @endphp
                                    <td>
                                        @if ($perm === 'full')
                                            <span class="perm-pill perm-full">Full Access</span>
                                        @elseif ($perm === 'read')
                                            <span class="perm-pill perm-read">View Only</span>
                                        @else
                                            <span class="perm-pill perm-none">Private</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="split-grid" id="architecture">
            <div class="panel-card">
                <span class="section-tag">Local Context First</span>
                <h3 style="font-family:var(--font-serif); font-size:1.35rem; margin:0 0 10px;">Dual BS/AD Calendar &amp; Nepal Governance</h3>
                <p style="color: var(--ink-700); font-size: 0.94rem; margin-bottom: 16px;">
                    No awkward date conversions. Every admission, holiday, attendance register, and receipt speaks both <strong>Bikram Sambat (BS)</strong> and <strong>Gregorian (AD)</strong>, with all <strong>7 Provinces</strong>, <strong>77 Districts</strong>, and <strong>753 Palikas</strong> ready out of the box.
                </p>
                <ul class="module-list">
                    <li>Algorithmic BS ↔ AD datepicker &amp; FullCalendar events</li>
                    <li>NPR (Rs.) ledger formatting &amp; bilingual English / Devanagari certificates</li>
                    <li>Nepal IEMIS school profile &amp; SEE candidate JSON export</li>
                </ul>
            </div>

            <div class="terminal-card">
                <div class="comment"># Handover a brand-new school in one calm command</div>
                <div class="cmd">$ git clone https://github.com/mohit282-cpu/SMS_Laravel.git</div>
                <div class="cmd">$ composer install --no-dev --optimize-autoloader</div>
                <div class="cmd">$ php artisan sms:install --force \</div>
                <div>&nbsp;&nbsp;--school-name="Apex Model Secondary School" \</div>
                <div>&nbsp;&nbsp;--school-address="Birendranagar-4, Surkhet" \</div>
                <div>&nbsp;&nbsp;--session="2083/84 BS"</div>
                <div class="comment" style="margin-top:12px;">✓ MySQL InnoDB verified • 753 Palikas seeded • Super Admin ready</div>
            </div>
        </div>
    </div>
</section>
@endsection
