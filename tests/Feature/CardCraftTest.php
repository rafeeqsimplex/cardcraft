<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Models\CardEnquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class CardCraftTest extends TestCase
{
    use RefreshDatabase;

    private function owner(array $o = []): array
    {
        $u = User::create(array_merge(['name' => 'Test Owner', 'email' => 'o@test.com', 'password_hash' => password_hash('Passw0rd!', PASSWORD_DEFAULT), 'role' => 'user', 'is_active' => 1, 'created_at' => now()], $o));
        $c = Card::create(['user_id' => $u->id, 'slug' => $u->email === 'o@test.com' ? 'test-biz' : 'biz-' . $u->id, 'business_name' => 'Test Biz', 'business_hours' => json_encode(default_business_hours())]);
        return [$u, $c];
    }

    public function test_public_pages_render(): void
    {
        $this->owner();
        $this->get('/')->assertOk()->assertSee('CardCraft');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/test-biz')->assertOk()->assertSee('Test Biz');
        $this->get('/nope')->assertNotFound();
        $this->get('/vcard/test-biz')->assertOk()->assertHeader('Content-Type', 'text/vcard; charset=utf-8');
    }

    public function test_guests_cannot_reach_dashboard_or_admin(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
        [$u] = $this->owner();
        $this->actingAs($u)->get('/admin')->assertRedirect('/dashboard');
    }

    public function test_login_logout_and_throttle(): void
    {
        [$u] = $this->owner();
        $this->post('/login', ['email' => 'o@test.com', 'password' => 'bad'])->assertRedirect();
        $this->post('/login', ['email' => 'o@test.com', 'password' => 'Passw0rd!'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($u);
        $this->assertDatabaseCount('login_logs', 1);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        RateLimiter::clear('login|127.0.0.1|o@test.com');
        for ($i = 0; $i < 6; $i++) {
            $this->post('/login', ['email' => 'o@test.com', 'password' => 'bad']);
        }
        $this->post('/login', ['email' => 'o@test.com', 'password' => 'Passw0rd!']);
        $this->assertGuest();
    }

    public function test_suspended_user_cannot_login(): void
    {
        $this->owner(['is_active' => 0]);
        $this->post('/login', ['email' => 'o@test.com', 'password' => 'Passw0rd!']);
        $this->assertGuest();
    }

    public function test_register_creates_user_and_card_and_blocks_bots(): void
    {
        $this->post('/register', ['name' => 'A', 'business_name' => 'Admin', 'email' => 'a@b.com', 'password' => 'longenough1'])
            ->assertRedirect('/dashboard/edit-card');
        $this->assertDatabaseHas('cards', ['slug' => 'admin-card']);   // reserved slug avoided
        $this->post('/logout');
        $this->post('/register', ['name' => 'Bot', 'business_name' => 'Spam', 'email' => 'bot@b.com', 'password' => 'longenough1', 'company_website' => 'x'])
            ->assertRedirect('/');
        $this->assertDatabaseMissing('users', ['email' => 'bot@b.com']);
        $this->post('/register', ['name' => 'Short', 'business_name' => 'X', 'email' => 's@b.com', 'password' => '123']);
        $this->assertDatabaseMissing('users', ['email' => 's@b.com']);
    }

    public function test_enquiry_validation_honeypot_and_throttle(): void
    {
        [, $c] = $this->owner();
        $ok = ['sender_name' => 'Ravi', 'sender_phone' => '9999999999', 'message' => 'Hello'];
        $this->post('/test-biz', $ok)->assertSessionHas('enquiry_success');
        $this->assertSame(1, CardEnquiry::count());
        $this->post('/test-biz', $ok + ['website_url' => 'spam']);
        $this->assertSame(1, CardEnquiry::count());
        $this->post('/test-biz', ['sender_name' => '', 'sender_phone' => '', 'message' => ''])->assertSessionHas('enquiry_error');
        $this->post('/test-biz', $ok);
        $this->post('/test-biz', $ok);
        $this->post('/test-biz', $ok)->assertSessionHas('enquiry_error'); // 4th real attempt throttled
        $this->assertSame(3, CardEnquiry::count());
    }

    public function test_track_validates_event_and_card(): void
    {
        [, $c] = $this->owner();
        $this->post('/track', ['card_id' => $c->id, 'event' => 'whatsapp'])->assertNoContent();
        $this->post('/track', ['card_id' => $c->id, 'event' => 'hack'])->assertNoContent();
        $this->post('/track', ['card_id' => 9999, 'event' => 'call'])->assertNoContent();
        $this->assertDatabaseCount('card_analytics', 1);
    }

    public function test_view_counted_once_and_source_saved(): void
    {
        [, $c] = $this->owner();
        $this->get('/test-biz?src=qr');
        $this->get('/test-biz?src=qr');
        $this->assertSame(1, $c->fresh()->total_views);
        $this->assertDatabaseHas('card_analytics', ['card_id' => $c->id, 'source' => 'qr']);
    }

    public function test_unpublished_card_hidden_but_visible_to_owner(): void
    {
        [$u, $c] = $this->owner();
        $c->update(['is_published' => 0]);
        $this->get('/test-biz')->assertNotFound();
        $this->get('/vcard/test-biz')->assertNotFound();
        $this->actingAs($u)->get('/test-biz')->assertOk();
    }

    public function test_edit_card_saves_and_sanitizes_urls(): void
    {
        [$u, $c] = $this->owner();
        $this->actingAs($u)->post('/dashboard/edit-card', [
            'business_name' => 'New Name', 'slug' => 'Login', 'theme_color' => 'rose', 'default_mode' => 'dark', 'is_published' => 1,
            'website' => 'javascript:alert(1)', 'map_url' => 'https://maps.google.com/?q=x',
            'social' => ['instagram' => 'javascript:alert(1)', 'facebook' => 'facebook.com/x'],
            'hours' => ['mon' => ['open' => '09:00', 'close' => 'zz']],
        ])->assertRedirect('/dashboard/edit-card');
        $c->refresh();
        $this->assertSame('New Name', $c->business_name);
        $this->assertSame('login-card', $c->slug);              // reserved slug
        $this->assertSame('rose', $c->theme_color);
        $this->assertSame('', $c->website);                      // bad scheme dropped
        $social = json_decode($c->social_links, true);
        $this->assertArrayNotHasKey('instagram', $social);
        $this->assertSame('https://facebook.com/x', $social['facebook']);
        $this->assertSame('18:30', json_decode($c->business_hours, true)['mon']['close']);
    }

    public function test_gallery_upload_rejects_non_images_and_accepts_png(): void
    {
        [$u, $c] = $this->owner();
        $this->actingAs($u)->post('/dashboard/gallery', ['action' => 'upload', 'images' => [UploadedFile::fake()->create('evil.php', 10, 'application/x-php')]]);
        $this->assertDatabaseCount('card_gallery', 0);
        $this->actingAs($u)->post('/dashboard/gallery', ['action' => 'upload', 'images' => [UploadedFile::fake()->image('ok.png', 800, 600)]]);
        $this->assertDatabaseCount('card_gallery', 1);
        $path = \App\Models\CardGallery::first()->image_path;
        $this->assertFileExists(public_path($path));
        $this->actingAs($u)->post('/dashboard/gallery', ['action' => 'delete', 'image_id' => \App\Models\CardGallery::first()->id]);
        $this->assertFileDoesNotExist(public_path($path));
    }

    public function test_cannot_touch_other_users_data(): void
    {
        [$u1, $c1] = $this->owner();
        [$u2, $c2] = $this->owner(['email' => 'two@test.com']);
        $c2->update(['slug' => 'other-biz']);
        $v = $c2->videos()->create(['title' => 't', 'youtube_url' => 'u', 'youtube_id' => 'aqz-KE-bpKQ', 'created_at' => now()]);
        $this->actingAs($u1)->post('/dashboard/videos', ['action' => 'delete', 'video_id' => $v->id]);
        $this->assertDatabaseHas('card_videos', ['id' => $v->id]);
    }

    public function test_videos_and_services_and_enquiry_management(): void
    {
        [$u, $c] = $this->owner();
        $this->actingAs($u)->post('/dashboard/videos', ['action' => 'add', 'title' => 'V', 'youtube_url' => 'https://youtu.be/aqz-KE-bpKQ']);
        $this->post('/dashboard/videos', ['action' => 'add', 'title' => 'bad', 'youtube_url' => 'nonsense']);
        $this->assertDatabaseCount('card_videos', 1);
        $this->post('/dashboard/services', ['action' => 'add', 'title' => 'Svc', 'price' => '₹10', 'description' => 'd']);
        $this->assertDatabaseHas('card_services', ['title' => 'Svc']);
        $e = CardEnquiry::create(['card_id' => $c->id, 'sender_name' => 'n', 'sender_phone' => 'p', 'message' => 'm', 'created_at' => now()]);
        $this->post('/dashboard/enquiries', ['action' => 'mark_read', 'enquiry_id' => $e->id]);
        $this->assertSame(1, (int) $e->fresh()->is_read);
        foreach (['/dashboard', '/dashboard/edit-card', '/dashboard/gallery', '/dashboard/videos', '/dashboard/services', '/dashboard/enquiries', '/dashboard/settings'] as $p) {
            $this->get($p)->assertOk();
        }
    }

    public function test_password_change(): void
    {
        [$u] = $this->owner();
        $this->actingAs($u)->post('/dashboard/settings', ['action' => 'change_password', 'current_password' => 'wrong', 'new_password' => 'newpassword1', 'confirm_password' => 'newpassword1']);
        $this->assertTrue(password_verify('Passw0rd!', $u->fresh()->password_hash));
        $this->post('/dashboard/settings', ['action' => 'change_password', 'current_password' => 'Passw0rd!', 'new_password' => 'newpassword1', 'confirm_password' => 'newpassword1']);
        $this->assertTrue(password_verify('newpassword1', $u->fresh()->password_hash));
    }

    public function test_admin_actions(): void
    {
        $admin = User::create(['name' => 'Adm', 'email' => 'adm@test.com', 'password_hash' => password_hash('x', PASSWORD_DEFAULT), 'role' => 'admin', 'is_active' => 1, 'created_at' => now()]);
        [$u, $c] = $this->owner();
        foreach (['/admin', '/admin/users', '/admin/cards', '/admin/logins'] as $p) {
            $this->actingAs($admin)->get($p)->assertOk();
        }
        $this->post('/admin/users', ['action' => 'create_business', 'name' => 'N', 'business_name' => 'Biz Two', 'email' => 'n@t.com', 'phone' => '9', 'password' => 'password123']);
        $this->assertDatabaseHas('cards', ['slug' => 'biz-two']);
        $this->post('/admin/users', ['action' => 'toggle_active', 'user_id' => $u->id]);
        $this->assertFalse((bool) $u->fresh()->is_active);
        $this->post('/admin/users', ['action' => 'toggle_active', 'user_id' => $admin->id]);  // cannot suspend self
        $this->assertTrue((bool) $admin->fresh()->is_active);
        $this->post('/admin/cards', ['action' => 'toggle_publish', 'card_id' => $c->id]);
        $this->assertFalse((bool) $c->fresh()->is_published);
        $this->post('/admin/users', ['action' => 'delete_user', 'user_id' => $u->id]);
        $this->assertDatabaseMissing('users', ['id' => $u->id]);
        $this->assertDatabaseMissing('cards', ['id' => $c->id]);       // cascade
    }

    public function test_security_headers(): void
    {
        $this->get('/login')->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }
}
