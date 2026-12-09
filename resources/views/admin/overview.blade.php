@extends('layouts.admin')
@section('content')
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-label">Business Owners</div>
        <div class="kpi-value">{!! number_format($stats['total_users']) !!}</div>
        <div class="kpi-sub">Registered business accounts</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Digital Cards</div>
        <div class="kpi-value">{!! number_format($stats['total_cards']) !!}</div>
        <div class="kpi-sub">Published: <strong>{!! number_format($stats['published_cards']) !!}</strong></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Total Card Visits</div>
        <div class="kpi-value">{!! number_format($stats['total_views']) !!}</div>
        <div class="kpi-sub">Today: <strong>{!! number_format($stats['today_views']) !!}</strong></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Total Logins</div>
        <div class="kpi-value">{!! number_format($stats['total_logins']) !!}</div>
        <div class="kpi-sub">Today: <strong>{!! number_format($stats['today_logins']) !!}</strong> · Leads: <strong>{!! number_format($stats['total_enquiries']) !!}</strong></div>
    </div>
</div>

<div class="form-grid-2">
    <section class="panel">
        <div class="panel-head">
            <h2 class="panel-title">Top Visited Digital Cards</h2>
            <a href="{{ url('admin/cards') }}" class="btn btn-sm btn-outline">View All</a>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Business</th>
                        <th>Status</th>
                        <th style="text-align:right;">Visits</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($topCards as $c)
                        <tr>
                            <td>
                                <a href="{{ card_url($c['slug']) }}" target="_blank" style="font-weight:700;color:var(--brand);">{{ $c['business_name'] }}</a>
                                <div style="font-size:0.78rem;color:var(--text-subtle);">/{{ $c['slug'] }} · {{ $c['owner_name'] }}</div>
                            </td>
                            <td>
                                <span class="badge {!! (int)$c['is_published'] ? 'badge-success' : 'badge-warning' !!}">
                                    {!! (int)$c['is_published'] ? 'Live' : 'Draft' !!}
                                </span>
                            </td>
                            <td style="text-align:right;font-weight:700;">{!! number_format((int)$c['total_views']) !!}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2 class="panel-title">Recent Login Activity</h2>
            <a href="{{ url('admin/logins') }}" class="btn btn-sm btn-outline">Full Log</a>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Logins</th>
                        <th>When</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentLogins as $l)
                        <tr>
                            <td>
                                <strong>{{ $l['name'] }}</strong>
                                <div style="font-size:0.78rem;color:var(--text-subtle);">{{ $l['email'] }}</div>
                            </td>
                            <td><span class="badge badge-brand">{!! (int)$l['login_count'] !!}</span></td>
                            <td style="font-size:0.82rem;color:var(--text-muted);">{{ time_ago($l['logged_in_at']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
