@extends('layouts.dashboard')
@section('content')
<section class="panel">
    <div class="panel-head">
        <h2 class="panel-title">Add New Gallery Images</h2>
        <span class="badge badge-brand">Auto-compressed for fast loading</span>
    </div>
    <form method="post" enctype="multipart/form-data">
        {!! csrf_field() !!}
        <input type="hidden" name="action" value="upload">
        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label">Select Image(s) *</label>
                <input type="file" name="images[]" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif" multiple required>
                <div class="form-hint">You can select multiple photos at once (JPG, PNG, WebP, max 5MB each).</div>
            </div>
            <div class="form-group">
                <label class="form-label">Caption (Optional)</label>
                <input type="text" name="caption" class="form-control" placeholder="e.g. Our Showroom, Recent Project...">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">{!! svg_icon('image', 17) !!} Upload to Gallery</button>
    </form>
</section>

<section class="panel">
    <div class="panel-head">
        <h2 class="panel-title">Existing Gallery Photos ({{ count($images) }})</h2>
    </div>
    @if (empty($images))
        <p style="color:var(--text-muted);margin:0;">No gallery photos uploaded yet. Upload your first photo above!</p>
    @else
        <div class="media-grid">
            @foreach ($images as $img)
                <div class="media-card">
                    <img src="{{ upload_url($img['image_path']) }}" alt="{{ $img['caption'] ?: 'Gallery image' }}" loading="lazy">
                    <div class="media-card-body">
                        <div style="font-size:0.86rem;font-weight:600;color:var(--text);">
                            {{ $img['caption'] ?: 'No caption' }}
                        </div>
                        <form method="post" onsubmit="return confirm('Remove this image permanently?');" style="margin-top:auto;">
                            {!! csrf_field() !!}
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="image_id" value="{!! (int)$img['id'] !!}">
                            <button type="submit" class="btn btn-sm btn-danger" style="width:100%;">
                                {!! svg_icon('trash', 15) !!} Remove Image
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
