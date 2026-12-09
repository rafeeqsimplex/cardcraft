<?php

namespace Database\Seeders;

use App\Models\Card;
use App\Models\CardAnalytic;
use App\Models\CardEnquiry;
use App\Models\CardGallery;
use App\Models\CardService;
use App\Models\CardVideo;
use App\Models\LoginLog;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Super admin + demo owner are created only when absent (safe to re-run).
        // Passwords come from env in production; defaults are for local demo only.
        $adminPass = env('SEED_ADMIN_PASSWORD', 'Admin@123');
        $demoPass = env('SEED_DEMO_PASSWORD', 'Demo@123');

        User::firstOrCreate(['email' => 'admin@cardcraft.local'], [
            'name' => 'Super Admin', 'password_hash' => password_hash($adminPass, PASSWORD_DEFAULT),
            'role' => 'admin', 'is_active' => 1, 'created_at' => now(),
        ]);

        if (env('SEED_DEMO', true) === false || env('SEED_DEMO') === 'false') {
            return;
        }

        $demo = User::where('email', 'demo@cardcraft.local')->first();
        if (!$demo) {
            $demo = User::create([
                'name' => 'Arjun Menon', 'email' => 'demo@cardcraft.local',
                'password_hash' => password_hash($demoPass, PASSWORD_DEFAULT),
                'role' => 'user', 'is_active' => 1, 'login_count' => 3, 'last_login_at' => now(), 'created_at' => now(),
            ]);
            LoginLog::create(['user_id' => $demo->id, 'ip_address' => '127.0.0.1', 'user_agent' => 'Mozilla/5.0 (Demo Seed)', 'logged_in_at' => now()]);
        }

        if (Card::where('slug', 'apex-studio')->exists()) {
            return;
        }

        $card = Card::create([
            'user_id' => $demo->id, 'slug' => 'apex-studio',
            'business_name' => 'Apex Creative Studio', 'owner_name' => 'Arjun Menon',
            'designation' => 'Founder & Creative Director', 'category' => 'Digital Agency & Branding',
            'tagline' => 'Crafting standout digital brands, high-speed websites & visual stories.',
            'about_us' => "Apex Creative Studio is a full-service branding, web development, and digital media agency based in Kochi. We partner with ambitious startups and established businesses to build memorable identities, mobile-first websites, and high-converting video campaigns.\n\nOur mission is simple: deliver agency-grade design with lightning-fast turnaround and measurable business impact.",
            'years_experience' => '8+ Years',
            'logo_path' => 'uploads/logos/demo_logo.png', 'cover_path' => 'uploads/covers/demo_cover.png',
            'phone_primary' => '+91 98765 43210', 'phone_secondary' => '+91 484 234 5678',
            'whatsapp_number' => '+919876543210',
            'whatsapp_message' => 'Hi Apex Creative Studio! I viewed your CardCraft digital card and would like to discuss a project.',
            'email' => 'hello@apexstudio.in', 'website' => 'https://apexstudio.in',
            'address' => '2nd Floor, Skyline Plaza, MG Road, Kochi, Kerala 682016',
            'map_url' => 'https://maps.google.com/?q=MG+Road+Kochi+Kerala',
            'social_links' => json_encode([
                'instagram' => 'https://instagram.com/apexstudio', 'facebook' => 'https://facebook.com/apexstudio',
                'youtube' => 'https://youtube.com/@apexstudio', 'linkedin' => 'https://linkedin.com/company/apexstudio',
                'telegram' => 'https://t.me/apexstudio',
            ]),
            'business_hours' => json_encode(default_business_hours()),
            'upi_id' => 'apexstudio@okaxis',
            'bank_details' => "Account Name: Apex Creative Studio\nBank: Federal Bank, MG Road Branch\nIFSC: FDRL0001234",
            'theme_color' => 'indigo', 'default_mode' => 'light', 'is_published' => 1, 'total_views' => 28,
        ]);

        foreach ([
            ['uploads/gallery/demo_gal_1.png', 'Brand Identity Showcase', 1],
            ['uploads/gallery/demo_gal_2.png', 'Responsive Web Application', 2],
            ['uploads/gallery/demo_gal_3.png', 'Our Creative Studio in Kochi', 3],
            ['uploads/gallery/demo_gal_4.png', 'Commercial Product Photography', 4],
        ] as [$p, $c, $o]) {
            CardGallery::create(['card_id' => $card->id, 'image_path' => $p, 'caption' => $c, 'sort_order' => $o, 'created_at' => now()]);
        }

        foreach ([
            ['Showreel 2026 — Brand & Motion Design', 'aqz-KE-bpKQ', 1],
            ['How Digital Visiting Cards Boost Business Leads', 'YE7VzlLtp-4', 2],
        ] as [$t, $id, $o]) {
            CardVideo::create(['card_id' => $card->id, 'title' => $t, 'youtube_url' => 'https://www.youtube.com/watch?v=' . $id, 'youtube_id' => $id, 'sort_order' => $o, 'created_at' => now()]);
        }

        foreach ([
            ['Business Website & SEO', '₹14,999', 'Ultra-fast mobile-friendly website with WhatsApp integration and Google indexing.', 'uploads/services/demo_srv_1.png', 1],
            ['Complete Brand Identity', '₹9,999', 'Custom logo suite, color palette, typography, and social media starter kit.', 'uploads/services/demo_srv_2.png', 2],
            ['Promo & Reel Production', '₹6,500', 'High-impact 60-second promotional video tailored for Instagram & YouTube.', 'uploads/services/demo_srv_3.png', 3],
        ] as [$t, $pr, $d, $img, $o]) {
            CardService::create(['card_id' => $card->id, 'title' => $t, 'price' => $pr, 'description' => $d, 'image_path' => $img, 'sort_order' => $o, 'created_at' => now()]);
        }

        foreach ([3, 5, 4, 7, 3, 6] as $idx => $cnt) {
            $daysAgo = 5 - $idx;
            for ($i = 0; $i < $cnt; $i++) {
                CardAnalytic::create([
                    'card_id' => $card->id, 'event_type' => 'view', 'visitor_hash' => hash('sha256', "seed-$idx-$i"),
                    'ip_address' => '127.0.0.1', 'user_agent' => 'Demo Browser',
                    'created_at' => date('Y-m-d H:i:s', strtotime("-$daysAgo days -" . ($i * 23) . ' minutes')),
                ]);
            }
        }
        foreach (['whatsapp', 'whatsapp', 'whatsapp', 'call', 'call', 'vcard', 'share'] as $k => $ev) {
            CardAnalytic::create([
                'card_id' => $card->id, 'event_type' => $ev, 'visitor_hash' => hash('sha256', "click-$k"),
                'ip_address' => '127.0.0.1', 'user_agent' => 'Demo Browser',
                'created_at' => date('Y-m-d H:i:s', strtotime("-$k hours")),
            ]);
        }

        CardEnquiry::create([
            'card_id' => $card->id, 'sender_name' => 'Rahul Nair', 'sender_phone' => '+91 99470 11223',
            'sender_email' => 'rahul@example.com',
            'message' => 'Hi Arjun, we need a new website and branding for our cafe in Calicut. Please call back.',
            'created_at' => now(),
        ]);
    }
}
