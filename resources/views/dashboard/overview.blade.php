@extends('layouts.dashboard')
@section('content')
<div class="share-banner">
    <div>
        <div style="font-size:0.82rem;opacity:0.88;font-weight:600;">Your Live Digital Visiting Card</div>
        <h2 style="margin:4px 0 8px;font-size:1.35rem;">{{ $card['business_name'] }}</h2>
        <div class="share-url-pill">{{ $publicUrl }}</div>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <button type="button" class="btn btn-sm" style="background:#fff;color:#0f172a;" data-copy="{{ $publicUrl }}">
            {!! svg_icon('copy', 15) !!} Copy Link
        </button>
        <a href="{{ $publicUrl }}" target="_blank" class="btn btn-sm" style="background:rgba(255,255,255,0.18);color:#fff;border-color:rgba(255,255,255,0.3);">
            {!! svg_icon('external', 15) !!} Open Card
        </a>
        <a href="{{ url('dashboard/edit-card') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.18);color:#fff;border-color:rgba(255,255,255,0.3);">
            {!! svg_icon('edit', 15) !!} Edit Details
        </a>
    </div>
</div>

<!-- KPI Stats -->
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-label">Total Page Visits</div>
        <div class="kpi-value">{!! number_format($stats['total_views']) !!}</div>
        <div class="kpi-sub">Today: <strong>{!! number_format($stats['today_views']) !!}</strong> · Unique: <strong>{!! number_format($stats['unique_visitors']) !!}</strong></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Action Clicks</div>
        <div class="kpi-value">{!! number_format($stats['total_clicks']) !!}</div>
        <div class="kpi-sub">WhatsApp: <strong>{!! $stats['clicks']['whatsapp'] !!}</strong> · Calls: <strong>{!! $stats['clicks']['call'] !!}</strong></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Contact Saves &amp; Shares</div>
        <div class="kpi-value">{!! number_format($stats['clicks']['vcard'] + $stats['clicks']['share']) !!}</div>
        <div class="kpi-sub">vCard Saves: <strong>{!! $stats['clicks']['vcard'] !!}</strong> · Shares: <strong>{!! $stats['clicks']['share'] !!}</strong></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Your Account Logins</div>
        <div class="kpi-value">{!! number_format((int)$user['login_count']) !!}</div>
        <div class="kpi-sub">Last: {{ time_ago($user['last_login_at']) }}</div>
    </div>
</div>

<div class="form-grid-2">
    <!-- 7-Day Visitor Chart -->
    <section class="panel">
        <div class="panel-head">
            <h2 class="panel-title">Last 7 Days — Card Visits</h2>
            <span class="badge badge-brand">Live Analytics</span>
        </div>
        @php
        $maxV = max(1, ...array_map(fn($r) => (int)$r['views'], $stats['trend']));
        @endphp
        <div class="bar-chart">
            @foreach ($stats['trend'] as $day)
                @php $pct = (int)round(($day['views'] / $maxV) * 100); @endphp
                <div class="bar-col" title="{{ $day['date'] }}: {!! $day['views'] !!} visits">
                    <span class="bar-val">{!! (int)$day['views'] !!}</span>
                    <div class="bar-fill" style="height: {!! max(6, $pct) !!}%;"></div>
                    <span class="bar-lbl">{{ $day['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Action Click Breakdown -->
    <section class="panel">
        <div class="panel-head">
            <h2 class="panel-title">Visitor Engagement Breakdown</h2>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <tbody>
                    <tr><td>WhatsApp Button Clicks</td><td style="text-align:right;font-weight:700;">{!! $stats['clicks']['whatsapp'] !!}</td></tr>
                    <tr><td>Phone Call Clicks</td><td style="text-align:right;font-weight:700;">{!! $stats['clicks']['call'] !!}</td></tr>
                    <tr><td>Save to Contacts (.vcf)</td><td style="text-align:right;font-weight:700;">{!! $stats['clicks']['vcard'] !!}</td></tr>
                    <tr><td>Card Shares</td><td style="text-align:right;font-weight:700;">{!! $stats['clicks']['share'] !!}</td></tr>
                    <tr><td>Map / Directions Clicks</td><td style="text-align:right;font-weight:700;">{!! $stats['clicks']['map'] !!}</td></tr>
                    <tr><td>Email / Website Clicks</td><td style="text-align:right;font-weight:700;">{!! $stats['clicks']['email'] + $stats['clicks']['website'] !!}</td></tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Recent Login History -->
<section class="panel">
    <div class="panel-head">
        <h2 class="panel-title">Your Recent Login Activity</h2>
        <span class="badge badge-success">Total Logins: {!! (int)$user['login_count'] !!}</span>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date &amp; Time</th>
                    <th>IP Address</th>
                    <th>Browser / Device</th>
                </tr>
            </thead>
            <tbody>
                @if (empty($recentLogins))
                    <tr><td colspan="3" style="color:var(--text-subtle);">No login history recorded yet.</td></tr>
                @else
                    @foreach ($recentLogins as $log)
                        <tr>
                            <td>{{ date('d M Y, g:i A', strtotime($log['logged_in_at'])) }}</td>
                            <td><code>{{ $log['ip_address'] }}</code></td>
                            <td style="color:var(--text-muted);max-width:400px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $log['user_agent'] }}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</section>
@endsection
