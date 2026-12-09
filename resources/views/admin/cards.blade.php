@extends('layouts.admin')
@section('content')
<section class="panel">
    <div class="panel-head">
        <h2 class="panel-title">All Business Profiles ({!! count($cards) !!})</h2>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Business Card</th>
                    <th>Owner</th>
                    <th>Visits</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cards as $c)
                    <tr>
                        <td>
                            <strong>{{ $c['business_name'] }}</strong>
                            <div style="font-size:0.78rem;color:var(--text-subtle);"><code>/{{ $c['slug'] }}</code></div>
                        </td>
                        <td>
                            {{ $c['user_name'] }}
                            <div style="font-size:0.78rem;color:var(--text-subtle);">{{ $c['user_email'] }}</div>
                        </td>
                        <td style="font-weight:700;">{!! number_format((int)$c['total_views']) !!}</td>
                        <td>
                            <span class="badge {!! (int)$c['is_published'] ? 'badge-success' : 'badge-warning' !!}">
                                {!! (int)$c['is_published'] ? 'Published' : 'Hidden' !!}
                            </span>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                <a href="{{ card_url($c['slug']) }}" target="_blank" class="btn btn-sm btn-outline">Open</a>
                                <form method="post">
                                    {!! csrf_field() !!}
                                    <input type="hidden" name="action" value="toggle_publish">
                                    <input type="hidden" name="card_id" value="{!! (int)$c['id'] !!}">
                                    <button type="submit" class="btn btn-sm btn-outline">{!! (int)$c['is_published'] ? 'Unpublish' : 'Publish' !!}</button>
                                </form>
                                <form method="post" onsubmit="return confirm('Delete this digital card?');">
                                    {!! csrf_field() !!}
                                    <input type="hidden" name="action" value="delete_card">
                                    <input type="hidden" name="card_id" value="{!! (int)$c['id'] !!}">
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
