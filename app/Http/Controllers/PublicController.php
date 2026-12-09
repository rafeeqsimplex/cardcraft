<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\CardEnquiry;
use App\Support\Analytics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class PublicController extends Controller
{
    public function home()
    {
        $featured = Card::where('is_published', 1)
            ->whereHas('user', fn ($q) => $q->where('is_active', 1))
            ->orderByDesc('total_views')->orderByDesc('id')->limit(6)
            ->get(['slug', 'business_name', 'category', 'tagline', 'logo_path', 'total_views'])->toArray();

        return view('home', [
            'featuredCards' => $featured,
            'user' => Auth::user()?->only(['id', 'name', 'role']),
        ]);
    }

    private function findCard(string $slug, bool $requireVisible = true): ?array
    {
        $card = Card::with('user:id,is_active')->where('slug', $slug)->first();
        if (!$card) {
            return null;
        }
        $viewer = Auth::user();
        $isOwnerOrAdmin = $viewer && ($viewer->role === 'admin' || (int) $viewer->id === (int) $card->user_id);
        if (!$isOwnerOrAdmin && (!$card->user->is_active || !$card->is_published)) {
            return null;
        }
        $arr = $card->toArray();
        $arr['_owner_or_admin'] = $isOwnerOrAdmin;
        unset($arr['user']);
        return $arr;
    }

    public function show(Request $request, string $slug)
    {
        $card = $this->findCard($slug);
        if (!$card) {
            return response()->view('card-404', [], 404);
        }
        $isOwnerOrAdmin = $card['_owner_or_admin'];
        $cardId = (int) $card['id'];

        $enquirySuccess = session('enquiry_success', '');
        $enquiryError = session('enquiry_error', '');

        if (!$isOwnerOrAdmin) {
            Analytics::record($request, $cardId, 'view', $request->query('src'));
        }

        $model = Card::find($cardId);
        $gallery = $model->gallery()->get()->toArray();
        $videos = $model->videos()->get()->toArray();
        $services = $model->services()->get()->toArray();

        $socials = json_decode($card['social_links'] ?? '{}', true) ?: [];
        $socials = array_filter($socials, fn ($v) => trim((string) $v) !== '');
        $hours = json_decode($card['business_hours'] ?? 'null', true);
        $themes = theme_presets();

        return view('card', [
            'card' => $card,
            'cardId' => $cardId,
            'isOwnerOrAdmin' => $isOwnerOrAdmin,
            'enquirySuccess' => $enquirySuccess,
            'enquiryError' => $enquiryError,
            'gallery' => $gallery,
            'videos' => $videos,
            'services' => $services,
            'socials' => $socials,
            'socialMeta' => social_platforms(),
            'hours' => $hours,
            'openStatus' => business_open_status($hours),
            'theme' => $themes[$card['theme_color']] ?? $themes['indigo'],
            'publicUrl' => card_url($card['slug']),
            'ogImage' => $card['logo_path'] ? upload_url($card['logo_path']) : ($card['cover_path'] ? upload_url($card['cover_path']) : ''),
            'waLink' => whatsapp_url($card['whatsapp_number'], $card['whatsapp_message']),
            'todayKey' => strtolower(date('D')),
        ]);
    }

    public function enquiry(Request $request, string $slug)
    {
        $card = $this->findCard($slug);
        if (!$card) {
            return response()->view('card-404', [], 404);
        }
        $back = redirect(card_url($card['slug']) . '#enquiry');

        // Honeypot: bots fill hidden fields, humans never see them
        if ($request->filled('website_url')) {
            return $back->with('enquiry_success', 'Thank you! Your enquiry has been sent to ' . $card['business_name'] . '.');
        }

        $key = 'enquiry|' . $request->ip() . '|' . $card['id'];
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return $back->with('enquiry_error', 'Too many enquiries sent. Please try again in a few minutes.');
        }

        $name = trim((string) $request->input('sender_name'));
        $phone = trim((string) $request->input('sender_phone'));
        $email = trim((string) $request->input('sender_email'));
        $message = trim((string) $request->input('message'));

        if ($name === '' || $phone === '' || $message === '') {
            return $back->with('enquiry_error', 'Please enter your name, phone number, and message.');
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $back->with('enquiry_error', 'Please enter a valid email address or leave it empty.');
        }
        RateLimiter::hit($key, 600);

        CardEnquiry::create([
            'card_id' => $card['id'],
            'sender_name' => mb_substr($name, 0, 120),
            'sender_phone' => mb_substr($phone, 0, 40),
            'sender_email' => mb_substr($email, 0, 190),
            'message' => mb_substr($message, 0, 1500),
            'created_at' => now(),
        ]);

        return $back->with('enquiry_success', 'Thank you! Your enquiry has been sent to ' . $card['business_name'] . '.');
    }

    public function vcard(Request $request, string $slug)
    {
        $card = Card::where('slug', $slug)->where('is_published', 1)
            ->whereHas('user', fn ($q) => $q->where('is_active', 1))->first();
        abort_unless($card, 404, 'Card not found.');

        Analytics::record($request, $card->id, 'vcard');

        $esc = function (?string $v): string {
            $v = str_replace(["\r\n", "\r", "\n"], ' ', (string) $v);
            return addcslashes($v, ',;\\');
        };
        $lines = ['BEGIN:VCARD', 'VERSION:3.0',
            'FN:' . $esc($card->owner_name ?: $card->business_name),
            'ORG:' . $esc($card->business_name)];
        if ($card->designation) $lines[] = 'TITLE:' . $esc($card->designation);
        if ($card->phone_primary) $lines[] = 'TEL;TYPE=WORK,VOICE:' . preg_replace('/[^0-9+]/', '', $card->phone_primary);
        if ($card->phone_secondary) $lines[] = 'TEL;TYPE=CELL:' . preg_replace('/[^0-9+]/', '', $card->phone_secondary);
        if ($card->whatsapp_number && $card->whatsapp_number !== $card->phone_primary) {
            $lines[] = 'TEL;TYPE=WHATSAPP,CELL:' . preg_replace('/[^0-9+]/', '', $card->whatsapp_number);
        }
        if ($card->email) $lines[] = 'EMAIL;TYPE=WORK:' . $esc($card->email);
        if ($card->website) $lines[] = 'URL:' . safe_external_url($card->website);
        $lines[] = 'URL;TYPE=DIGITALCARD:' . card_url($card->slug);
        if ($card->address) $lines[] = 'ADR;TYPE=WORK:;;' . $esc($card->address) . ';;;;';
        if ($card->tagline) $lines[] = 'NOTE:' . $esc($card->tagline);
        $lines[] = 'END:VCARD';

        $filename = preg_replace('/[^a-z0-9_-]/i', '-', $card->slug) . '.vcf';
        return response(implode("\r\n", $lines) . "\r\n", 200, [
            'Content-Type' => 'text/vcard; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function track(Request $request)
    {
        $cardId = (int) $request->input('card_id');
        $event = trim((string) $request->input('event'));
        if ($cardId > 0 && $event !== '' && $event !== 'view' && in_array($event, Analytics::EVENTS, true)) {
            $exists = Card::where('id', $cardId)->where('is_published', 1)->exists();
            if ($exists) {
                Analytics::record($request, $cardId, $event);
            }
        }
        return response('', 204);
    }
}
