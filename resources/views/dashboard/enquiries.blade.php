@extends('layouts.dashboard')
@section('content')
<section class="panel">
    <div class="panel-head">
        <h2 class="panel-title">Inbox ({!! count($enquiries) !!})</h2>
    </div>
    @if (empty($enquiries))
        <p style="color:var(--text-muted);margin:0;">No customer enquiries yet. When visitors submit the enquiry form on your digital card, they will appear here.</p>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Visitor</th>
                        <th>Message</th>
                        <th>Received</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($enquiries as $enq)
                        <tr>
                            <td>
                                <strong>{{ $enq['sender_name'] }}</strong>
                                @if (!(int)$enq['is_read'])
                                    <span class="badge badge-danger" style="margin-left:6px;">New</span>
                                @endif
                                <div style="font-size:0.82rem;color:var(--text-muted);">{{ $enq['sender_phone'] }}</div>
                                @if (!empty($enq['sender_email']))
                                    <div style="font-size:0.78rem;color:var(--text-subtle);">{{ $enq['sender_email'] }}</div>
                                @endif
                            </td>
                            <td style="max-width:360px;white-space:pre-line;">{{ $enq['message'] }}</td>
                            <td style="white-space:nowrap;color:var(--text-subtle);">{{ time_ago($enq['created_at']) }}</td>
                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                    <a href="{{ whatsapp_url($enq['sender_phone'], 'Hi ' . $enq['sender_name'] . ', thank you for contacting ' . $card['business_name'] . '!') }}" target="_blank" rel="noopener" class="btn btn-sm btn-whatsapp">WhatsApp</a>
                                    @if (!(int)$enq['is_read'])
                                        <form method="post" style="display:inline;">
                                            {!! csrf_field() !!}
                                            <input type="hidden" name="action" value="mark_read">
                                            <input type="hidden" name="enquiry_id" value="{!! (int)$enq['id'] !!}">
                                            <button type="submit" class="btn btn-sm btn-outline">Mark Read</button>
                                        </form>
                                    @endif
                                    <form method="post" style="display:inline;" onsubmit="return confirm('Delete this enquiry?');">
                                        {!! csrf_field() !!}
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="enquiry_id" value="{!! (int)$enq['id'] !!}">
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
