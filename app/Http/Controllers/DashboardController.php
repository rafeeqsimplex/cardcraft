<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\CardEnquiry;
use App\Models\CardGallery;
use App\Models\CardService;
use App\Models\CardVideo;
use App\Models\LoginLog;
use App\Models\User;
use App\Support\Analytics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    private function init(): array
    {
        $user = Auth::user();
        $card = Card::where('user_id', $user->id)->orderBy('id')->first();
        if (!$card) {
            $card = Card::create([
                'user_id' => $user->id,
                'slug' => unique_slug($user->name . '-card'),
                'business_name' => $user->name . ' Business',
                'owner_name' => $user->name,
                'email' => $user->email,
                'business_hours' => json_encode(default_business_hours()),
                'theme_color' => 'indigo', 'default_mode' => 'light', 'is_published' => 1,
            ]);
        }
        return [$user, $card];
    }

    private function page(string $view, string $title, string $nav, array $data = [])
    {
        [$user, $card] = $this->init();
        return view($view, array_merge($data, [
            'title' => $title,
            'activeNav' => $nav,
            'user' => array_merge($user->only(['id', 'name', 'email', 'role', 'login_count']), ['last_login_at' => (string) $user->last_login_at, 'created_at' => (string) $user->created_at]),
            'card' => $card->toArray(),
            'unread' => CardEnquiry::where('card_id', $card->id)->where('is_read', 0)->count(),
        ]));
    }

    private function back(string $path, ?string $type = null, ?string $msg = null)
    {
        if ($type) set_flash($type, $msg);
        return redirect($path);
    }

    private function cleanUrl(?string $url, int $max): string
    {
        $url = safe_external_url(trim((string) $url));
        $host = parse_url($url, PHP_URL_HOST);
        if ($url === '' || !$host || !preg_match('#^https?://#i', $url)) {
            return '';
        }
        return mb_substr($url, 0, $max);
    }

    public function overview()
    {
        [$user, $card] = $this->init();
        return $this->page('dashboard.overview', 'Overview & Analytics', 'overview', [
            'stats' => Analytics::cardStats($card->id),
            'publicUrl' => card_url($card->slug),
            'recentLogins' => LoginLog::where('user_id', $user->id)->orderByDesc('id')->limit(6)
                ->get(['ip_address', 'user_agent', 'logged_in_at'])
                ->map(fn ($l) => ['ip_address' => $l->ip_address, 'user_agent' => $l->user_agent, 'logged_in_at' => (string) $l->logged_in_at])->all(),
        ]);
    }

    public function editCard()
    {
        [, $card] = $this->init();
        return $this->page('dashboard.edit-card', 'Edit Digital Card', 'edit', [
            'themes' => theme_presets(),
            'socialMeta' => social_platforms(),
            'socials' => json_decode($card->social_links ?? '{}', true) ?: [],
            'hours' => json_decode($card->business_hours ?? 'null', true) ?: default_business_hours(),
        ]);
    }

    public function saveCard(Request $request)
    {
        [, $card] = $this->init();
        $themes = theme_presets();
        $socialMeta = social_platforms();

        $businessName = trim((string) $request->input('business_name'));
        if ($businessName === '') {
            return $this->back('/dashboard/edit-card', 'error', 'Business Name is required.');
        }

        $raw = trim((string) $request->input('slug', $card->slug));
        $slug = unique_slug($raw !== '' ? $raw : $businessName, $card->id);

        $paths = ['logo' => $card->logo_path, 'cover' => $card->cover_path, 'payment_qr' => $card->payment_qr_path];
        $specs = ['logo' => ['logos', 512, 85, 'Logo'], 'cover' => ['covers', 1400, 82, 'Cover'], 'payment_qr' => ['payments', 700, 85, 'Payment QR']];
        foreach ($specs as $field => [$dir, $w, $q, $label]) {
            if ($request->filled('remove_' . $field)) {
                delete_upload($paths[$field]);
                $paths[$field] = null;
            }
            if ($request->hasFile($field)) {
                $res = process_image_upload($request->file($field), $dir, $w, $q);
                if ($res['ok']) {
                    delete_upload($paths[$field]);
                    $paths[$field] = $res['path'];
                } else {
                    set_flash('warning', $label . ': ' . $res['error']);
                }
            }
        }
        [$logoPath, $coverPath, $payQr] = [$paths['logo'], $paths['cover'], $paths['payment_qr']];

        $socials = [];
        foreach (array_keys($socialMeta) as $key) {
            $val = trim((string) $request->input("social.$key", ''));
            if ($val !== '') {
                $clean = $this->cleanUrl($val, 300);
                if ($clean !== '') $socials[$key] = $clean;
            }
        }

        $hours = [];
        foreach (default_business_hours() as $dayKey => $def) {
            $open = trim((string) $request->input("hours.$dayKey.open", $def['open']));
            $close = trim((string) $request->input("hours.$dayKey.close", $def['close']));
            $hours[$dayKey] = [
                'label' => $def['label'],
                'open' => preg_match('/^\d{2}:\d{2}$/', $open) ? $open : $def['open'],
                'close' => preg_match('/^\d{2}:\d{2}$/', $close) ? $close : $def['close'],
                'closed' => $request->boolean("hours.$dayKey.closed"),
            ];
        }

        $theme = (string) $request->input('theme_color');
        $t = fn (string $k, int $n) => mb_substr(trim((string) $request->input($k, '')), 0, $n);

        $card->update([
            'slug' => $slug,
            'business_name' => mb_substr($businessName, 0, 160),
            'owner_name' => $t('owner_name', 120), 'designation' => $t('designation', 120),
            'category' => $t('category', 100), 'tagline' => $t('tagline', 255),
            'about_us' => trim((string) $request->input('about_us', '')),
            'years_experience' => $t('years_experience', 40),
            'logo_path' => $logoPath, 'cover_path' => $coverPath, 'payment_qr_path' => $payQr,
            'phone_primary' => $t('phone_primary', 40), 'phone_secondary' => $t('phone_secondary', 40),
            'whatsapp_number' => $t('whatsapp_number', 40), 'whatsapp_message' => $t('whatsapp_message', 255),
            'email' => $t('email', 190),
            'website' => $this->cleanUrl($request->input('website'), 255),
            'address' => trim((string) $request->input('address', '')),
            'map_url' => $this->cleanUrl($request->input('map_url'), 500),
            'social_links' => json_encode($socials),
            'business_hours' => json_encode($hours),
            'upi_id' => $t('upi_id', 120),
            'bank_details' => trim((string) $request->input('bank_details', '')),
            'theme_color' => isset($themes[$theme]) ? $theme : 'indigo',
            'default_mode' => $request->input('default_mode') === 'dark' ? 'dark' : 'light',
            'is_published' => $request->filled('is_published') ? 1 : 0,
        ]);

        return $this->back('/dashboard/edit-card', 'success', 'Your Digital Visiting Card has been updated!');
    }

    public function gallery()
    {
        [, $card] = $this->init();
        return $this->page('dashboard.gallery', 'Photo Gallery', 'gallery', [
            'images' => $card->gallery()->get()->toArray(),
        ]);
    }

    public function galleryAction(Request $request)
    {
        [, $card] = $this->init();
        $action = $request->input('action');
        if ($action === 'upload') {
            $caption = mb_substr(trim((string) $request->input('caption', '')), 0, 200);
            $files = array_filter((array) $request->file('images', []));
            if (!$files) {
                set_flash('error', 'Please select at least one image to upload.');
            } else {
                $uploaded = 0;
                $errors = [];
                foreach (array_slice($files, 0, 20) as $file) {
                    $res = process_image_upload($file, 'gallery', 1200, 82);
                    if ($res['ok']) {
                        CardGallery::create(['card_id' => $card->id, 'image_path' => $res['path'], 'caption' => $caption, 'created_at' => now()]);
                        $uploaded++;
                    } else {
                        $errors[] = $file->getClientOriginalName() . ': ' . $res['error'];
                    }
                }
                if ($uploaded > 0) set_flash('success', "$uploaded image(s) added to your gallery!");
                if ($errors) set_flash('warning', implode(' | ', $errors));
            }
        } elseif ($action === 'delete') {
            $row = CardGallery::where('id', (int) $request->input('image_id'))->where('card_id', $card->id)->first();
            if ($row) {
                delete_upload($row->image_path);
                $row->delete();
                set_flash('success', 'Image removed from gallery.');
            }
        }
        return redirect('/dashboard/gallery');
    }

    public function videos()
    {
        [, $card] = $this->init();
        return $this->page('dashboard.videos', 'YouTube Videos', 'videos', ['videos' => $card->videos()->get()->toArray()]);
    }

    public function videosAction(Request $request)
    {
        [, $card] = $this->init();
        $action = $request->input('action');
        if ($action === 'add') {
            $title = mb_substr(trim((string) $request->input('title', '')), 0, 180);
            $ytUrl = trim((string) $request->input('youtube_url', ''));
            $ytId = extract_youtube_id($ytUrl);
            if (!$ytId) {
                set_flash('error', 'Could not extract a valid YouTube Video ID from that URL.');
            } else {
                CardVideo::create(['card_id' => $card->id, 'title' => $title, 'youtube_url' => mb_substr($ytUrl, 0, 300), 'youtube_id' => $ytId, 'created_at' => now()]);
                set_flash('success', 'YouTube video added to your card!');
            }
        } elseif ($action === 'delete') {
            CardVideo::where('id', (int) $request->input('video_id'))->where('card_id', $card->id)->delete();
            set_flash('success', 'Video removed.');
        }
        return redirect('/dashboard/videos');
    }

    public function services()
    {
        [, $card] = $this->init();
        return $this->page('dashboard.services', 'Products & Services', 'services', ['services' => $card->services()->get()->toArray()]);
    }

    public function servicesAction(Request $request)
    {
        [, $card] = $this->init();
        $action = $request->input('action');
        if ($action === 'add') {
            $title = mb_substr(trim((string) $request->input('title', '')), 0, 160);
            if ($title === '') {
                set_flash('error', 'Product or Service title is required.');
            } else {
                $img = null;
                if ($request->hasFile('image')) {
                    $res = process_image_upload($request->file('image'), 'services', 900, 82);
                    if ($res['ok']) $img = $res['path']; else set_flash('warning', 'Image skipped: ' . $res['error']);
                }
                CardService::create([
                    'card_id' => $card->id, 'title' => $title,
                    'price' => mb_substr(trim((string) $request->input('price', '')), 0, 60),
                    'description' => trim((string) $request->input('description', '')),
                    'image_path' => $img, 'created_at' => now(),
                ]);
                set_flash('success', 'Product/Service added!');
            }
        } elseif ($action === 'delete') {
            $row = CardService::where('id', (int) $request->input('service_id'))->where('card_id', $card->id)->first();
            if ($row) {
                delete_upload($row->image_path);
                $row->delete();
                set_flash('success', 'Product/Service removed.');
            }
        }
        return redirect('/dashboard/services');
    }

    public function enquiries()
    {
        [, $card] = $this->init();
        return $this->page('dashboard.enquiries', 'Customer Enquiries', 'enquiries', [
            'enquiries' => $card->enquiries()->get()->map(fn ($e) => array_merge($e->toArray(), ['created_at' => (string) $e->created_at]))->all(),
        ]);
    }

    public function enquiriesAction(Request $request)
    {
        [, $card] = $this->init();
        $q = CardEnquiry::where('id', (int) $request->input('enquiry_id'))->where('card_id', $card->id);
        if ($request->input('action') === 'mark_read') {
            $q->update(['is_read' => 1]);
        } elseif ($request->input('action') === 'delete') {
            $q->delete();
            set_flash('success', 'Enquiry deleted.');
        }
        return redirect('/dashboard/enquiries');
    }

    public function settings()
    {
        return $this->page('dashboard.settings', 'Account Settings', 'settings');
    }

    public function settingsAction(Request $request)
    {
        $user = Auth::user();
        if ($request->input('action') === 'update_profile') {
            $name = mb_substr(trim((string) $request->input('name', '')), 0, 120);
            $email = strtolower(trim((string) $request->input('email', '')));
            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                set_flash('error', 'Please enter a valid name and email.');
            } elseif (User::where('email', $email)->where('id', '!=', $user->id)->exists()) {
                set_flash('error', 'That email address is already in use.');
            } else {
                $user->update(['name' => $name, 'email' => $email]);
                set_flash('success', 'Account profile updated.');
            }
        } elseif ($request->input('action') === 'change_password') {
            $current = (string) $request->input('current_password');
            $new = (string) $request->input('new_password');
            $confirm = (string) $request->input('confirm_password');
            if (!password_verify($current, $user->password_hash)) {
                set_flash('error', 'Current password is incorrect.');
            } elseif (strlen($new) < 8) {
                set_flash('error', 'New password must be at least 8 characters.');
            } elseif ($new !== $confirm) {
                set_flash('error', 'New passwords do not match.');
            } else {
                $user->update(['password_hash' => password_hash($new, PASSWORD_DEFAULT)]);
                set_flash('success', 'Password changed successfully.');
            }
        }
        return redirect('/dashboard/settings');
    }
}
