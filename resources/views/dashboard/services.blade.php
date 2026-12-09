@extends('layouts.dashboard')
@section('content')
<section class="panel">
    <div class="panel-head">
        <h2 class="panel-title">Add Product or Service</h2>
    </div>
    <form method="post" enctype="multipart/form-data">
        {!! csrf_field() !!}
        <input type="hidden" name="action" value="add">
        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label">Title *</label>
                <input type="text" name="title" class="form-control" required placeholder="e.g. Custom Website Design">
            </div>
            <div class="form-group">
                <label class="form-label">Price (Optional)</label>
                <input type="text" name="price" class="form-control" placeholder="e.g. ₹4,999 or Starting ₹999">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="2" placeholder="Briefly describe this product or service..."></textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Image (Optional)</label>
            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
        </div>
        <button type="submit" class="btn btn-primary">{!! svg_icon('briefcase', 17) !!} Add Product / Service</button>
    </form>
</section>

<section class="panel">
    <div class="panel-head">
        <h2 class="panel-title">Your Products &amp; Services ({!! count($services) !!})</h2>
    </div>
    @if (empty($services))
        <p style="color:var(--text-muted);margin:0;">No products or services added yet.</p>
    @else
        <div class="media-grid">
            @foreach ($services as $srv)
                <div class="media-card">
                    @if (!empty($srv['image_path']))
                        <img src="{{ upload_url($srv['image_path']) }}" alt="{{ $srv['title'] }}" loading="lazy">
                    @endif
                    <div class="media-card-body">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;">
                            <strong>{{ $srv['title'] }}</strong>
                            @if (!empty($srv['price']))
                                <span class="badge badge-brand">{{ $srv['price'] }}</span>
                            @endif
                        </div>
                        @if (!empty($srv['description']))
                            <p style="margin:0;font-size:0.83rem;color:var(--text-muted);">{{ $srv['description'] }}</p>
                        @endif
                        <form method="post" onsubmit="return confirm('Remove this item?');" style="margin-top:auto;">
                            {!! csrf_field() !!}
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="service_id" value="{!! (int)$srv['id'] !!}">
                            <button type="submit" class="btn btn-sm btn-danger" style="width:100%;">
                                {!! svg_icon('trash', 15) !!} Remove
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
