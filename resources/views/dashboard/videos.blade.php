@extends('layouts.dashboard')
@section('content')
<section class="panel">
    <div class="panel-head">
        <h2 class="panel-title">Add a YouTube Video</h2>
    </div>
    <form method="post">
        {!! csrf_field() !!}
        <input type="hidden" name="action" value="add">
        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label">YouTube Video URL or ID *</label>
                <input type="text" name="youtube_url" class="form-control" required placeholder="https://www.youtube.com/watch?v=... or https://youtu.be/...">
                <div class="form-hint">Supports standard videos, youtu.be share links, and YouTube Shorts.</div>
            </div>
            <div class="form-group">
                <label class="form-label">Video Title (Optional)</label>
                <input type="text" name="title" class="form-control" placeholder="e.g. Company Introduction / Product Demo">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">{!! svg_icon('video', 17) !!} Add YouTube Video</button>
    </form>
</section>

<section class="panel">
    <div class="panel-head">
        <h2 class="panel-title">Added Videos ({!! count($videos) !!})</h2>
    </div>
    @if (empty($videos))
        <p style="color:var(--text-muted);margin:0;">No YouTube videos added yet.</p>
    @else
        <div class="media-grid">
            @foreach ($videos as $vid)
                <div class="media-card">
                    <img src="https://i.ytimg.com/vi/{{ $vid['youtube_id'] }}/hqdefault.jpg" alt="{{ $vid['title'] ?: 'YouTube Video' }}" loading="lazy">
                    <div class="media-card-body">
                        <div style="font-size:0.88rem;font-weight:700;">{{ $vid['title'] ?: 'Untitled Video' }}</div>
                        <div style="font-size:0.78rem;color:var(--text-subtle);">ID: <code>{{ $vid['youtube_id'] }}</code></div>
                        <form method="post" onsubmit="return confirm('Remove this video?');" style="margin-top:auto;">
                            {!! csrf_field() !!}
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="video_id" value="{!! (int)$vid['id'] !!}">
                            <button type="submit" class="btn btn-sm btn-danger" style="width:100%;">
                                {!! svg_icon('trash', 15) !!} Remove Video
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
