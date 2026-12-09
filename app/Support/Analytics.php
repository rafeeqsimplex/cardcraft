<?php

namespace App\Support;

use App\Models\Card;
use App\Models\CardAnalytic;
use App\Models\CardEnquiry;
use App\Models\LoginLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Analytics
{
    public const EVENTS = ['view', 'call', 'whatsapp', 'vcard', 'share', 'email', 'website', 'map'];
    public const SOURCES = ['qr', 'nfc', 'link', 'wa', 'ig', 'fb'];

    public static function visitorHash(Request $r): string
    {
        return hash('sha256', ($r->ip() ?? '0.0.0.0') . '|' . ($r->userAgent() ?? '') . '|' . date('Y-m-d'));
    }

    public static function record(Request $r, int $cardId, string $event = 'view', ?string $source = null): void
    {
        if (!in_array($event, self::EVENTS, true)) {
            return;
        }
        $hash = self::visitorHash($r);
        if ($event === 'view') {
            $recent = CardAnalytic::where('card_id', $cardId)
                ->where('event_type', 'view')
                ->where('visitor_hash', $hash)
                ->where('created_at', '>=', now()->subMinutes(15))
                ->exists();
            if ($recent) {
                return;
            }
            Card::where('id', $cardId)->increment('total_views');
        }
        $source = in_array($source, self::SOURCES, true) ? $source : null;
        CardAnalytic::create([
            'card_id'      => $cardId,
            'event_type'   => $event,
            'visitor_hash' => $hash,
            'ip_address'   => substr((string) $r->ip(), 0, 45),
            'user_agent'   => substr((string) $r->userAgent(), 0, 255),
            'referrer'     => substr((string) $r->headers->get('referer', ''), 0, 255),
            'source'       => $source,
            'created_at'   => now(),
        ]);
    }

    public static function cardStats(int $cardId): array
    {
        $views = CardAnalytic::where('card_id', $cardId)->where('event_type', 'view');
        $total = (clone $views)->count();
        $unique = (clone $views)->distinct()->count('visitor_hash');
        $today = (clone $views)->where('created_at', '>=', now()->startOfDay())->count();

        $clicks = ['call' => 0, 'whatsapp' => 0, 'vcard' => 0, 'share' => 0, 'email' => 0, 'website' => 0, 'map' => 0];
        $rows = CardAnalytic::where('card_id', $cardId)->where('event_type', '!=', 'view')
            ->select('event_type', DB::raw('COUNT(*) as cnt'))->groupBy('event_type')->get();
        foreach ($rows as $row) {
            $clicks[$row->event_type] = (int) $row->cnt;
        }

        $since = now()->subDays(6)->startOfDay();
        $byDate = [];
        foreach ((clone $views)->where('created_at', '>=', $since)->pluck('created_at') as $ts) {
            $d = \Illuminate\Support\Carbon::parse($ts)->format('Y-m-d');
            $byDate[$d] = ($byDate[$d] ?? 0) + 1;
        }
        $trend = [];
        for ($i = 6; $i >= 0; $i--) {
            $key = date('Y-m-d', strtotime("-$i days"));
            $trend[] = ['date' => $key, 'label' => date('D', strtotime($key)), 'views' => $byDate[$key] ?? 0];
        }

        return [
            'total_views'      => $total,
            'unique_visitors'  => $unique,
            'today_views'      => $today,
            'clicks'           => $clicks,
            'total_clicks'     => array_sum($clicks),
            'trend'            => $trend,
            'unread_enquiries' => CardEnquiry::where('card_id', $cardId)->where('is_read', 0)->count(),
            'sources'          => CardAnalytic::where('card_id', $cardId)->where('event_type', 'view')->whereNotNull('source')
                ->select('source', DB::raw('COUNT(*) as cnt'))->groupBy('source')->pluck('cnt', 'source')->all(),
        ];
    }

    public static function platformStats(): array
    {
        $startToday = now()->startOfDay();
        return [
            'total_users'     => User::where('role', 'user')->count(),
            'total_cards'     => Card::count(),
            'published_cards' => Card::where('is_published', 1)->count(),
            'total_views'     => CardAnalytic::where('event_type', 'view')->count(),
            'today_views'     => CardAnalytic::where('event_type', 'view')->where('created_at', '>=', $startToday)->count(),
            'total_logins'    => LoginLog::count(),
            'today_logins'    => LoginLog::where('logged_in_at', '>=', $startToday)->count(),
            'total_enquiries' => CardEnquiry::count(),
        ];
    }
}
