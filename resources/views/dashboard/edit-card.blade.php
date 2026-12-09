@extends('layouts.dashboard')
@section('content')
<form method="post" enctype="multipart/form-data">
    {!! csrf_field() !!}

    <!-- 1. Business Profile -->
    <section class="panel">
        <div class="panel-head">
            <h2 class="panel-title">1. Business Profile &amp; About Us</h2>
            <label style="display:inline-flex;align-items:center;gap:8px;font-weight:600;font-size:0.88rem;cursor:pointer;">
                <input type="checkbox" name="is_published" value="1" {!! (int)$card['is_published'] ? 'checked' : '' !!}>
                Published (Publicly Visible)
            </label>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label">Business / Company Name *</label>
                <input type="text" name="business_name" class="form-control" required value="{{ $card['business_name'] }}">
            </div>
            <div class="form-group">
                <label class="form-label">Custom Card URL Slug</label>
                <input type="text" name="slug" class="form-control" value="{{ $card['slug'] }}" placeholder="your-business-name">
                <div class="form-hint">Live URL: <code>{{ card_url($card['slug']) }}</code></div>
            </div>
            <div class="form-group">
                <label class="form-label">Owner / Contact Person Name</label>
                <input type="text" name="owner_name" class="form-control" value="{{ $card['owner_name'] }}">
            </div>
            <div class="form-group">
                <label class="form-label">Designation / Role</label>
                <input type="text" name="designation" class="form-control" value="{{ $card['designation'] }}" placeholder="Founder &amp; CEO">
            </div>
            <div class="form-group">
                <label class="form-label">Business Category</label>
                <input type="text" name="category" class="form-control" value="{{ $card['category'] }}" placeholder="e.g. Real Estate, Clinic, Digital Agency">
            </div>
            <div class="form-group">
                <label class="form-label">Years of Experience</label>
                <input type="text" name="years_experience" class="form-control" value="{{ $card['years_experience'] }}" placeholder="e.g. 8+ Years">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Short Tagline</label>
            <input type="text" name="tagline" class="form-control" value="{{ $card['tagline'] }}" placeholder="A crisp one-line summary of your business">
        </div>

        <div class="form-group">
            <label class="form-label">About Us (Full Description)</label>
            <textarea name="about_us" class="form-control" rows="5" placeholder="Tell visitors about your company, services, and values...">{{ $card['about_us'] }}</textarea>
        </div>
    </section>

    <!-- 2. Branding & Theme -->
    <section class="panel">
        <div class="panel-head">
            <h2 class="panel-title">2. Logo, Cover Banner &amp; Theme</h2>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label">Business Logo (Square recommended)</label>
                @if (!empty($card['logo_path']))
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;">
                        <img src="{{ upload_url($card['logo_path']) }}" alt="Logo" style="width:68px;height:68px;border-radius:14px;object-fit:cover;border:1px solid var(--border);">
                        <label style="font-size:0.84rem;color:var(--danger);cursor:pointer;">
                            <input type="checkbox" name="remove_logo" value="1"> Remove current logo
                        </label>
                    </div>
                @endif
                <input type="file" name="logo" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
            </div>

            <div class="form-group">
                <label class="form-label">Cover Banner (Wide 1200×480 recommended)</label>
                @if (!empty($card['cover_path']))
                    <div style="margin-bottom:10px;">
                        <img src="{{ upload_url($card['cover_path']) }}" alt="Cover" style="width:100%;max-height:90px;border-radius:12px;object-fit:cover;border:1px solid var(--border);margin-bottom:6px;">
                        <label style="font-size:0.84rem;color:var(--danger);cursor:pointer;">
                            <input type="checkbox" name="remove_cover" value="1"> Remove current cover
                        </label>
                    </div>
                @endif
                <input type="file" name="cover" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Accent Color Theme</label>
            <div class="swatch-grid">
                @foreach ($themes as $key => $t)
                    <label class="swatch-option {!! $card['theme_color'] === $key ? 'selected' : '' !!}">
                        <input type="radio" name="theme_color" value="{{ $key }}" {!! $card['theme_color'] === $key ? 'checked' : '' !!} onchange="this.closest('.swatch-grid').querySelectorAll('.swatch-option').forEach(el=>el.classList.remove('selected'));this.parentElement.classList.add('selected');">
                        <span class="swatch-dot" style="background:{{ $t['primary'] }};"></span>
                        <span>{{ $t['name'] }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="form-group" style="max-width:260px;">
            <label class="form-label">Default Card Appearance</label>
            <select name="default_mode" class="form-control">
                <option value="light" {!! $card['default_mode'] === 'light' ? 'selected' : '' !!}>Light Mode (Visitors can still toggle)</option>
                <option value="dark" {!! $card['default_mode'] === 'dark' ? 'selected' : '' !!}>Dark Mode (Visitors can still toggle)</option>
            </select>
        </div>
    </section>

    <!-- 3. Advanced Contact & WhatsApp -->
    <section class="panel">
        <div class="panel-head">
            <h2 class="panel-title">3. Advanced Contact &amp; WhatsApp Details</h2>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label">Primary Phone Number</label>
                <input type="tel" name="phone_primary" class="form-control" value="{{ $card['phone_primary'] }}" placeholder="+91 98765 43210">
            </div>
            <div class="form-group">
                <label class="form-label">Secondary / Office Phone</label>
                <input type="tel" name="phone_secondary" class="form-control" value="{{ $card['phone_secondary'] }}" placeholder="+91 484 234 5678">
            </div>
            <div class="form-group">
                <label class="form-label">WhatsApp Number (with country code)</label>
                <input type="tel" name="whatsapp_number" class="form-control" value="{{ $card['whatsapp_number'] }}" placeholder="+919876543210">
            </div>
            <div class="form-group">
                <label class="form-label">Pre-filled WhatsApp Greeting Message</label>
                <input type="text" name="whatsapp_message" class="form-control" value="{{ $card['whatsapp_message'] }}">
            </div>
            <div class="form-group">
                <label class="form-label">Business Email</label>
                <input type="email" name="email" class="form-control" value="{{ $card['email'] }}">
            </div>
            <div class="form-group">
                <label class="form-label">Website URL</label>
                <input type="text" name="website" class="form-control" value="{{ $card['website'] }}" placeholder="https://yourwebsite.com">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Full Office / Shop Address</label>
            <textarea name="address" class="form-control" rows="2">{{ $card['address'] }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Google Maps Link</label>
            <input type="text" name="map_url" class="form-control" value="{{ $card['map_url'] }}" placeholder="https://maps.google.com/?q=...">
        </div>
    </section>

    <!-- 4. Social Media Links -->
    <section class="panel">
        <div class="panel-head">
            <h2 class="panel-title">4. Social Media Links</h2>
        </div>
        <div class="form-grid-2">
            @foreach ($socialMeta as $key => $meta)
                <div class="form-group">
                    <label class="form-label">{{ $meta['label'] }}</label>
                    <input type="text" name="social[{{ $key }}]" class="form-control" value="{{ $socials[$key] ?? '' }}" placeholder="{{ $meta['placeholder'] }}">
                </div>
            @endforeach
        </div>
    </section>

    <!-- 5. Payment & UPI -->
    <section class="panel">
        <div class="panel-head">
            <h2 class="panel-title">5. Payment &amp; UPI Details (Optional)</h2>
        </div>
        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label">UPI ID (GPay / PhonePe / Paytm)</label>
                <input type="text" name="upi_id" class="form-control" value="{{ $card['upi_id'] }}" placeholder="yourbusiness@okaxis">
            </div>
            <div class="form-group">
                <label class="form-label">Payment QR Code Image</label>
                @if (!empty($card['payment_qr_path']))
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;">
                        <img src="{{ upload_url($card['payment_qr_path']) }}" alt="Payment QR" style="width:60px;height:60px;border-radius:8px;border:1px solid var(--border);">
                        <label style="font-size:0.84rem;color:var(--danger);cursor:pointer;">
                            <input type="checkbox" name="remove_payment_qr" value="1"> Remove QR
                        </label>
                    </div>
                @endif
                <input type="file" name="payment_qr" class="form-control" accept="image/jpeg,image/png,image/webp">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Bank Account Details</label>
            <textarea name="bank_details" class="form-control" rows="3" placeholder="Account Name, Bank, Account No., IFSC...">{{ $card['bank_details'] }}</textarea>
        </div>
    </section>

    <!-- 6. Business Hours -->
    <section class="panel">
        <div class="panel-head">
            <h2 class="panel-title">6. Business Hours</h2>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Opens</th>
                        <th>Closes</th>
                        <th>Closed</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach (default_business_hours() as $dayKey => $def)
                        @php $row = $hours[$dayKey] ?? $def; @endphp
                        <tr>
                            <td><strong>{{ $def['label'] }}</strong></td>
                            <td><input type="time" name="hours[{{ $dayKey }}][open]" class="form-control" style="max-width:140px;" value="{{ $row['open'] ?? $def['open'] }}"></td>
                            <td><input type="time" name="hours[{{ $dayKey }}][close]" class="form-control" style="max-width:140px;" value="{{ $row['close'] ?? $def['close'] }}"></td>
                            <td>
                                <label style="cursor:pointer;">
                                    <input type="checkbox" name="hours[{{ $dayKey }}][closed]" value="1" {!! !empty($row['closed']) ? 'checked' : '' !!}> Closed
                                </label>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div style="display:flex;gap:12px;justify-content:flex-end;margin-bottom:30px;">
        <a href="{{ card_url($card['slug']) }}" target="_blank" class="btn btn-outline">Preview Card</a>
        <button type="submit" class="btn btn-primary btn-lg">Save All Changes</button>
    </div>
</form>
@endsection
