<!DOCTYPE html>
<html lang="en" data-default-theme="{{ $card['default_mode'] ?: 'light' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $card['business_name'] }}{!! $card['tagline'] ? ' — ' . e($card['tagline']) : '' !!}</title>
    <meta name="description" content="{{ $card['tagline'] ?: substr((string)$card['about_us'], 0, 155) }}">

    <!-- Open Graph / WhatsApp Link Preview -->
    <meta property="og:type" content="profile">
    <meta property="og:title" content="{{ $card['business_name'] }}">
    <meta property="og:description" content="{{ $card['tagline'] ?: $card['designation'] ?: APP_TAGLINE }}">
    <meta property="og:url" content="{{ $publicUrl }}">
    @if ($ogImage)
    <meta property="og:image" content="{{ $ogImage }}">
    @endif
    <meta name="theme-color" content="{{ $theme['primary'] }}">

    <link rel="stylesheet" href="{{ url('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ url('assets/css/card.css') }}">
    <style>
        :root {
            --brand: {{ $theme['primary'] }};
            --brand-2: {{ $theme['secondary'] }};
            --brand-soft: {{ $theme['soft'] }};
        }
    </style>
    <script src="{{ url('assets/js/theme.js') }}"></script>
</head>
<body class="dvc-page">

<div class="dvc-shell">
    <!-- Top Floating Bar -->
    <header class="dvc-topbar">
        <a href="{{ url('/') }}" class="dvc-brand-pill" title="Powered by {{ APP_NAME }}">
            <span class="dvc-brand-dot"></span>
            <span>{{ APP_NAME }}</span>
        </a>
        <div class="dvc-topbar-actions">
            @if ($isOwnerOrAdmin)
                <a href="{{ url('dashboard/edit-card') }}" class="btn btn-sm btn-outline" style="border-radius:999px;">
                    {!! svg_icon('edit', 14) !!} Edit
                </a>
            @endif
            <button type="button" class="btn-icon" data-open-qr title="Show QR Code" aria-label="Show QR Code">
                {!! svg_icon('qr', 18) !!}
            </button>
            <button type="button" class="btn-icon" data-share-card title="Share Card" aria-label="Share Card">
                {!! svg_icon('share', 18) !!}
            </button>
            {!! theme_toggle_button() !!}
        </div>
    </header>

    @if (!(int)$card['is_published'])
        <div class="alert alert-warning">
            <span>Draft Mode: Only you can see this card until published.</span>
        </div>
    @endif

    <!-- Hero Profile Card -->
    <section class="dvc-hero">
        <div class="dvc-cover">
            @if (!empty($card['cover_path']))
                <img src="{{ upload_url($card['cover_path']) }}" alt="{{ $card['business_name'] }} cover" loading="eager">
            @endif
        </div>

        <div class="dvc-hero-body">
            <div class="dvc-logo-wrap">
                @if (!empty($card['logo_path']))
                    <img src="{{ upload_url($card['logo_path']) }}" alt="{{ $card['business_name'] }} logo" loading="eager">
                @else
                    <div class="dvc-logo-fallback">{{ strtoupper(substr($card['business_name'], 0, 2)) }}</div>
                @endif
            </div>

            @if (!empty($card['category']))
                <div class="dvc-category">
                    <span class="badge badge-brand">{{ $card['category'] }}</span>
                </div>
            @endif

            <h1 class="dvc-title">{{ $card['business_name'] }}</h1>

            @if (!empty($card['owner_name']) || !empty($card['designation']))
                <p class="dvc-owner">
                    {{ $card['owner_name'] }}
                    {!! ($card['owner_name'] && $card['designation']) ? ' · ' : '' !!}
                    {{ $card['designation'] }}
                </p>
            @endif

            @if (!empty($card['tagline']))
                <p class="dvc-tagline">{{ $card['tagline'] }}</p>
            @endif

            <div class="dvc-status-row">
                @if ($openStatus['has_hours'])
                    <span class="badge {!! $openStatus['is_open'] ? 'badge-success' : 'badge-danger' !!}">
                        <span class="status-dot {!! $openStatus['is_open'] ? 'open' : 'closed' !!}"></span>
                        {{ $openStatus['text'] }}
                    </span>
                @endif
                @if (!empty($card['years_experience']))
                    <span class="badge badge-brand">{{ $card['years_experience'] }} Experience</span>
                @endif
            </div>

            <!-- Quick Action Grid -->
            <div class="dvc-quick-actions">
                @if (!empty($card['phone_primary']))
                    <a href="{{ tel_url($card['phone_primary']) }}" class="quick-btn" data-track="call">
                        <span class="quick-btn-icon">{!! svg_icon('phone', 19) !!}</span>
                        <span>Call</span>
                    </a>
                @endif
                @if (!empty($card['whatsapp_number']))
                    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="quick-btn wa" data-track="whatsapp">
                        <span class="quick-btn-icon">{!! svg_icon('whatsapp', 19) !!}</span>
                        <span>WhatsApp</span>
                    </a>
                @endif
                @if (!empty($card['email']))
                    <a href="mailto:{{ $card['email'] }}" class="quick-btn" data-track="email">
                        <span class="quick-btn-icon">{!! svg_icon('mail', 19) !!}</span>
                        <span>Email</span>
                    </a>
                @endif
                @if (!empty($card['map_url']))
                    <a href="{{ safe_external_url($card['map_url']) }}" target="_blank" rel="noopener" class="quick-btn" data-track="map">
                        <span class="quick-btn-icon">{!! svg_icon('map', 19) !!}</span>
                        <span>Map</span>
                    </a>
                @endif
                @if (!empty($card['website']))
                    <a href="{{ safe_external_url($card['website']) }}" target="_blank" rel="noopener" class="quick-btn" data-track="website">
                        <span class="quick-btn-icon">{!! svg_icon('globe', 19) !!}</span>
                        <span>Website</span>
                    </a>
                @endif
            </div>

            <!-- Primary CTA Row -->
            <div class="dvc-cta-row">
                <a href="{{ vcard_url($card['slug']) }}" class="btn btn-primary" data-track="vcard">
                    {!! svg_icon('user-plus', 18) !!} Save Contact
                </a>
                @if (!empty($card['whatsapp_number']))
                    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-whatsapp" data-track="whatsapp">
                        {!! svg_icon('whatsapp', 18) !!} WhatsApp
                    </a>
                @else
                    <button type="button" class="btn btn-outline" data-share-card>
                        {!! svg_icon('share', 18) !!} Share Card
                    </button>
                @endif
            </div>
        </div>
    </section>

    <!-- About Us Section -->
    @if (!empty($card['about_us']))
    <section class="dvc-section" id="about">
        <div class="dvc-section-head">
            <h2 class="dvc-section-title">{!! svg_icon('info', 19) !!} About Us</h2>
        </div>
        <p class="dvc-about">{{ $card['about_us'] }}</p>
    </section>
    @endif

    <!-- Contact Details Section -->
    <section class="dvc-section" id="contact">
        <div class="dvc-section-head">
            <h2 class="dvc-section-title">{!! svg_icon('phone', 19) !!} Contact Details</h2>
        </div>
        <div class="contact-list">
            @if (!empty($card['phone_primary']))
                <a href="{{ tel_url($card['phone_primary']) }}" class="contact-item" data-track="call">
                    <span class="contact-icon">{!! svg_icon('phone', 19) !!}</span>
                    <span class="contact-meta">
                        <span class="contact-label">Primary Phone</span>
                        <div class="contact-value">{{ $card['phone_primary'] }}</div>
                    </span>
                </a>
            @endif

            @if (!empty($card['phone_secondary']))
                <a href="{{ tel_url($card['phone_secondary']) }}" class="contact-item" data-track="call">
                    <span class="contact-icon">{!! svg_icon('phone', 19) !!}</span>
                    <span class="contact-meta">
                        <span class="contact-label">Alternate / Office Phone</span>
                        <div class="contact-value">{{ $card['phone_secondary'] }}</div>
                    </span>
                </a>
            @endif

            @if (!empty($card['whatsapp_number']))
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="contact-item" data-track="whatsapp">
                    <span class="contact-icon wa">{!! svg_icon('whatsapp', 19) !!}</span>
                    <span class="contact-meta">
                        <span class="contact-label">WhatsApp Direct</span>
                        <div class="contact-value">{{ $card['whatsapp_number'] }}</div>
                    </span>
                </a>
            @endif

            @if (!empty($card['email']))
                <a href="mailto:{{ $card['email'] }}" class="contact-item" data-track="email">
                    <span class="contact-icon">{!! svg_icon('mail', 19) !!}</span>
                    <span class="contact-meta">
                        <span class="contact-label">Email Address</span>
                        <div class="contact-value">{{ $card['email'] }}</div>
                    </span>
                </a>
            @endif

            @if (!empty($card['website']))
                <a href="{{ safe_external_url($card['website']) }}" target="_blank" rel="noopener" class="contact-item" data-track="website">
                    <span class="contact-icon">{!! svg_icon('globe', 19) !!}</span>
                    <span class="contact-meta">
                        <span class="contact-label">Website</span>
                        <div class="contact-value">{{ $card['website'] }}</div>
                    </span>
                </a>
            @endif

            @if (!empty($card['address']))
                <a href="{{ !empty($card['map_url']) ? safe_external_url($card['map_url']) : 'https://maps.google.com/?q=' . rawurlencode($card['address']) }}" target="_blank" rel="noopener" class="contact-item" data-track="map">
                    <span class="contact-icon">{!! svg_icon('map', 19) !!}</span>
                    <span class="contact-meta">
                        <span class="contact-label">Location · Tap for Directions</span>
                        <div class="contact-value">{{ $card['address'] }}</div>
                    </span>
                </a>
            @endif
        </div>
    </section>

    <!-- Social Media Links -->
    @if (!empty($socials))
    <section class="dvc-section" id="social">
        <div class="dvc-section-head">
            <h2 class="dvc-section-title">{!! svg_icon('share', 19) !!} Follow Us</h2>
        </div>
        <div class="social-grid">
            @foreach ($socials as $key => $link)
                @php
                $meta = $socialMeta[$key] ?? ['label' => ucfirst($key), 'color' => '#4f46e5'];
                $ext = safe_external_url($link);
                if (!$ext) continue;
                @endphp
                <a href="{{ $ext }}" target="_blank" rel="noopener" class="social-pill">
                    <span class="social-dot" style="background: {{ $meta['color'] }};">
                        {{ strtoupper(substr($meta['label'], 0, 2)) }}
                    </span>
                    <span>{{ $meta['label'] }}</span>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Products & Services Showcase -->
    @if (!empty($services))
    <section class="dvc-section" id="services">
        <div class="dvc-section-head">
            <h2 class="dvc-section-title">{!! svg_icon('briefcase', 19) !!} Products &amp; Services</h2>
            <span class="badge badge-brand">{!! count($services) !!}</span>
        </div>
        <div class="services-list">
            @foreach ($services as $srv)
                <article class="service-card">
                    @if (!empty($srv['image_path']))
                        <img src="{{ upload_url($srv['image_path']) }}" alt="{{ $srv['title'] }}" class="service-img" loading="lazy">
                    @endif
                    <div class="service-body">
                        <div class="service-top">
                            <h3 class="service-title">{{ $srv['title'] }}</h3>
                            @if (!empty($srv['price']))
                                <span class="service-price">{{ $srv['price'] }}</span>
                            @endif
                        </div>
                        @if (!empty($srv['description']))
                            <p class="service-desc">{{ $srv['description'] }}</p>
                        @endif
                        @if (!empty($card['whatsapp_number']))
                            @php $srvWa = whatsapp_url($card['whatsapp_number'], "Hi {$card['business_name']}, I'm interested in: {$srv['title']}"); @endphp
                            <a href="{{ $srvWa }}" target="_blank" rel="noopener" class="btn btn-sm btn-whatsapp" data-track="whatsapp">
                                {!! svg_icon('whatsapp', 15) !!} Enquire on WhatsApp
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    @endif

    <!-- YouTube Videos (Lazy-Load Facade) -->
    @if (!empty($videos))
    <section class="dvc-section" id="videos">
        <div class="dvc-section-head">
            <h2 class="dvc-section-title">{!! svg_icon('video', 19) !!} Featured Videos</h2>
            <span class="badge badge-brand">{!! count($videos) !!}</span>
        </div>
        <div class="videos-list">
            @foreach ($videos as $vid)
                <div class="yt-card">
                    <div class="yt-facade" data-yt-id="{{ $vid['youtube_id'] }}" role="button" tabindex="0" aria-label="Play video {{ $vid['title'] ?: 'YouTube Video' }}">
                        <img src="https://i.ytimg.com/vi/{{ $vid['youtube_id'] }}/hqdefault.jpg" alt="{{ $vid['title'] ?: 'YouTube video thumbnail' }}" loading="lazy">
                        <button type="button" class="yt-play-btn" aria-label="Play video">
                            {!! svg_icon('play', 24) !!}
                        </button>
                    </div>
                    @if (!empty($vid['title']))
                        <div class="yt-title">{{ $vid['title'] }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Image Gallery -->
    @if (!empty($gallery))
    <section class="dvc-section" id="gallery">
        <div class="dvc-section-head">
            <h2 class="dvc-section-title">{!! svg_icon('image', 19) !!} Photo Gallery</h2>
            <span class="badge badge-brand">{!! count($gallery) !!}</span>
        </div>
        <div class="gallery-grid">
            @foreach ($gallery as $img)
                @php $src = upload_url($img['image_path']); @endphp
                <div class="gallery-thumb" data-full="{{ $src }}" data-caption="{{ $img['caption'] }}">
                    <img src="{{ $src }}" alt="{{ $img['caption'] ?: $card['business_name'] . ' photo' }}" loading="lazy">
                    @if (!empty($img['caption']))
                        <div class="gallery-cap">{{ $img['caption'] }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Payment & UPI Details -->
    @if (!empty($card['upi_id']) || !empty($card['payment_qr_path']) || !empty($card['bank_details']))
    <section class="dvc-section" id="payment">
        <div class="dvc-section-head">
            <h2 class="dvc-section-title">{!! svg_icon('wallet', 19) !!} Payment Details</h2>
        </div>
        @if (!empty($card['upi_id']))
            <div class="upi-box">
                <div>
                    <div class="contact-label">UPI ID (GPay / PhonePe / Paytm)</div>
                    <div class="upi-id">{{ $card['upi_id'] }}</div>
                </div>
                <button type="button" class="btn btn-sm btn-outline" data-copy-text="{{ $card['upi_id'] }}">
                    {!! svg_icon('copy', 15) !!} Copy
                </button>
            </div>
        @endif
        @if (!empty($card['payment_qr_path']))
            <img src="{{ upload_url($card['payment_qr_path']) }}" alt="Payment QR Code" class="payment-qr-img" loading="lazy">
        @endif
        @if (!empty($card['bank_details']))
            <div class="bank-pre">{{ $card['bank_details'] }}</div>
        @endif
    </section>
    @endif

    <!-- Business Hours -->
    @if (!empty($hours) && is_array($hours))
    <section class="dvc-section" id="hours">
        <div class="dvc-section-head">
            <h2 class="dvc-section-title">{!! svg_icon('clock', 19) !!} Business Hours</h2>
            @if ($openStatus['has_hours'])
                <span class="badge {!! $openStatus['is_open'] ? 'badge-success' : 'badge-danger' !!}">
                    {!! $openStatus['is_open'] ? 'Open' : 'Closed' !!}
                </span>
            @endif
        </div>
        <div class="hours-list">
            @foreach ($hours as $dayKey => $row)
                <div class="hours-row {!! $dayKey === $todayKey ? 'today' : '' !!}">
                    <span>{{ $row['label'] ?? ucfirst($dayKey) }}</span>
                    <span>
                        @if (!empty($row['closed']))
                            Closed
                        @else
                            {{ format_time_12h($row['open'] ?? '09:00') }} – {{ format_time_12h($row['close'] ?? '18:00') }}
                        @endif
                    </span>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Direct Enquiry Form -->
    <section class="dvc-section" id="enquiry">
        <div class="dvc-section-head">
            <h2 class="dvc-section-title">{!! svg_icon('send', 19) !!} Send an Enquiry</h2>
        </div>
        @if ($enquirySuccess)
            <div class="alert alert-success">{{ $enquirySuccess }}</div>
        @elseif ($enquiryError)
            <div class="alert alert-error">{{ $enquiryError }}</div>
        @endif
        <form method="post" action="{{ card_url($card['slug']) }}#enquiry">
            {!! csrf_field() !!}
            <div style="position:absolute;left:-9999px;" aria-hidden="true"><label>Leave this empty<input type="text" name="website_url" tabindex="-1" autocomplete="off"></label></div>
            <div class="form-group">
                <label class="form-label" for="sender_name">Your Name *</label>
                <input type="text" id="sender_name" name="sender_name" class="form-control" required placeholder="Enter your full name">
            </div>
            <div class="form-group">
                <label class="form-label" for="sender_phone">Phone / WhatsApp Number *</label>
                <input type="tel" id="sender_phone" name="sender_phone" class="form-control" required placeholder="+91 98765 43210">
            </div>
            <div class="form-group">
                <label class="form-label" for="sender_email">Email (Optional)</label>
                <input type="email" id="sender_email" name="sender_email" class="form-control" placeholder="you@example.com">
            </div>
            <div class="form-group">
                <label class="form-label" for="message">Message *</label>
                <textarea id="message" name="message" class="form-control" required placeholder="How can we help you?"></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">
                {!! svg_icon('send', 17) !!} Send Enquiry
            </button>
        </form>
    </section>

    <!-- Footer -->
    <footer class="dvc-footer">
        <p>Create your own Digital Visiting Card with <a href="{{ url('register') }}">{{ APP_NAME }}</a></p>
    </footer>
</div>

<!-- Sticky Bottom Mobile Action Bar -->
<nav class="dvc-sticky-bar" aria-label="Quick contact actions">
    <a href="{{ tel_url($card['phone_primary']) }}" class="sticky-item" data-track="call">
        {!! svg_icon('phone', 18) !!}
        <span>Call</span>
    </a>
    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="sticky-item wa" data-track="whatsapp">
        {!! svg_icon('whatsapp', 18) !!}
        <span>WhatsApp</span>
    </a>
    <a href="{{ vcard_url($card['slug']) }}" class="sticky-item save" data-track="vcard">
        {!! svg_icon('user-plus', 18) !!}
        <span>Save</span>
    </a>
    <button type="button" class="sticky-item" data-open-qr>
        {!! svg_icon('qr', 18) !!}
        <span>QR</span>
    </button>
</nav>

<!-- QR Code Modal -->
<div class="modal-backdrop" id="cc-qr-modal" role="dialog" aria-modal="true" aria-label="Card QR Code">
    <div class="modal-box">
        <button type="button" class="btn-icon modal-close" id="cc-qr-close" aria-label="Close">
            {!! svg_icon('x', 18) !!}
        </button>
        <h3 style="margin:0 0 6px;">{{ $card['business_name'] }}</h3>
        <p style="margin:0;font-size:0.86rem;color:var(--text-muted);">Scan to open this Digital Visiting Card</p>
        <div class="qr-frame">
            <img id="cc-qr-img" alt="QR Code" width="220" height="220">
        </div>
        <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
            <button type="button" class="btn btn-primary btn-sm" id="cc-qr-download">
                {!! svg_icon('download', 16) !!} Download QR
            </button>
            <button type="button" class="btn btn-outline btn-sm" data-share-card>
                {!! svg_icon('share', 16) !!} Share Link
            </button>
        </div>
    </div>
</div>

<!-- Gallery Lightbox -->
<div class="lightbox" id="cc-lightbox" role="dialog" aria-modal="true" aria-label="Image viewer">
    <button type="button" class="btn-icon lightbox-close" id="cc-lb-close" aria-label="Close">
        {!! svg_icon('x', 20) !!}
    </button>
    <button type="button" class="btn-icon lightbox-nav lightbox-prev" id="cc-lb-prev" aria-label="Previous">
        {!! svg_icon('chevron-left', 22) !!}
    </button>
    <img id="cc-lightbox-img" src="" alt="Gallery preview">
    <div class="lightbox-caption" id="cc-lightbox-cap"></div>
    <button type="button" class="btn-icon lightbox-nav lightbox-next" id="cc-lb-next" aria-label="Next">
        {!! svg_icon('chevron-right', 22) !!}
    </button>
</div>

<script>
window.CARDCRAFT_CARD = {
    cardId: {!! (int)$cardId !!},
    slug: {!! json_encode($card['slug']) !!},
    title: {!! json_encode($card['business_name']) !!},
    tagline: {!! json_encode($card['tagline'] ?: '') !!},
    url: {!! json_encode($publicUrl) !!},
    trackUrl: {!! json_encode(url('track')) !!}
};
</script>
<script src="{{ url('assets/js/card.js') }}"></script>
</body>
</html>
