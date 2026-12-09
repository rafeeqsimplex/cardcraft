<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\LoginLog;
use App\Models\User;
use App\Support\Analytics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    private function page(string $view, string $title, string $nav, array $data = [])
    {
        return view($view, array_merge($data, [
            'title' => $title, 'activeNav' => $nav,
            'admin' => Auth::user()->only(['id', 'name', 'email', 'role']),
        ]));
    }

    private function rows($q): array
    {
        return array_map(fn ($r) => (array) $r, $q->all());
    }

    public function overview()
    {
        $topCards = $this->rows(DB::table('cards as c')->join('users as u', 'u.id', '=', 'c.user_id')
            ->orderByDesc('c.total_views')->limit(8)
            ->get(['c.id', 'c.business_name', 'c.slug', 'c.total_views', 'c.is_published', 'u.name as owner_name']));
        $recentLogins = $this->rows(DB::table('login_logs as l')->join('users as u', 'u.id', '=', 'l.user_id')
            ->orderByDesc('l.id')->limit(8)
            ->get(['l.logged_in_at', 'l.ip_address', 'u.name', 'u.email', 'u.role', 'u.login_count']));
        return $this->page('admin.overview', 'Platform Overview', 'overview', [
            'stats' => Analytics::platformStats(), 'topCards' => $topCards, 'recentLogins' => $recentLogins,
        ]);
    }

    public function users()
    {
        $users = $this->rows(DB::table('users as u')->orderByDesc('u.id')->get([
            'u.*',
            DB::raw('(SELECT slug FROM cards WHERE user_id = u.id ORDER BY id ASC LIMIT 1) AS card_slug'),
            DB::raw('(SELECT business_name FROM cards WHERE user_id = u.id ORDER BY id ASC LIMIT 1) AS business_name'),
        ]));
        return $this->page('admin.users', 'Business Owners & Accounts', 'users', ['users' => $users]);
    }

    public function usersAction(Request $request)
    {
        $admin = Auth::user();
        $action = $request->input('action');
        if ($action === 'create_business') {
            $name = trim((string) $request->input('name'));
            $business = trim((string) $request->input('business_name'));
            $email = strtolower(trim((string) $request->input('email')));
            $phone = trim((string) $request->input('phone'));
            $password = (string) $request->input('password');
            if ($name === '' || $business === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
                set_flash('error', 'Please fill all fields (password min 8 chars).');
            } elseif (User::where('email', $email)->exists()) {
                set_flash('error', 'Email already registered.');
            } else {
                try {
                    $slug = DB::transaction(function () use ($name, $business, $email, $phone, $password) {
                        $u = User::create(['name' => mb_substr($name, 0, 120), 'email' => $email, 'password_hash' => password_hash($password, PASSWORD_DEFAULT), 'role' => 'user', 'is_active' => 1, 'created_at' => now()]);
                        $slug = unique_slug($business);
                        Card::create([
                            'user_id' => $u->id, 'slug' => $slug, 'business_name' => mb_substr($business, 0, 160), 'owner_name' => mb_substr($name, 0, 120),
                            'phone_primary' => mb_substr($phone, 0, 40), 'whatsapp_number' => mb_substr($phone, 0, 40), 'email' => $email,
                            'business_hours' => json_encode(default_business_hours()), 'theme_color' => 'indigo', 'default_mode' => 'light', 'is_published' => 1,
                        ]);
                        return $slug;
                    });
                    set_flash('success', "Created business account & live card: /$slug");
                } catch (\Throwable $e) {
                    report($e);
                    set_flash('error', 'Failed to create business profile.');
                }
            }
        } elseif ($action === 'toggle_active') {
            $uid = (int) $request->input('user_id');
            if ($uid !== (int) $admin->id) {
                User::where('id', $uid)->update(['is_active' => DB::raw('CASE WHEN is_active = 1 THEN 0 ELSE 1 END')]);
                set_flash('success', 'User status updated.');
            }
        } elseif ($action === 'delete_user') {
            $uid = (int) $request->input('user_id');
            if ($uid !== (int) $admin->id) {
                User::where('id', $uid)->delete();
                set_flash('success', 'User and their digital card(s) deleted.');
            }
        }
        return redirect('/admin/users');
    }

    public function cards()
    {
        $cards = $this->rows(DB::table('cards as c')->join('users as u', 'u.id', '=', 'c.user_id')
            ->orderByDesc('c.id')->get(['c.*', 'u.name as user_name', 'u.email as user_email']));
        return $this->page('admin.cards', 'All Digital Cards', 'cards', ['cards' => $cards]);
    }

    public function cardsAction(Request $request)
    {
        $id = (int) $request->input('card_id');
        if ($request->input('action') === 'toggle_publish') {
            Card::where('id', $id)->update(['is_published' => DB::raw('CASE WHEN is_published = 1 THEN 0 ELSE 1 END')]);
            set_flash('success', 'Card visibility updated.');
        } elseif ($request->input('action') === 'delete_card') {
            $card = Card::find($id);
            if ($card) {
                foreach ([$card->logo_path, $card->cover_path, $card->payment_qr_path] as $p) delete_upload($p);
                $card->delete();
            }
            set_flash('success', 'Card deleted.');
        }
        return redirect('/admin/cards');
    }

    public function logins()
    {
        $logs = $this->rows(DB::table('login_logs as l')->join('users as u', 'u.id', '=', 'l.user_id')
            ->orderByDesc('l.id')->limit(100)->get(['l.*', 'u.name', 'u.email', 'u.role', 'u.login_count']));
        return $this->page('admin.logins', 'Login Analytics & Audit Log', 'logins', [
            'totalLogins' => LoginLog::count(),
            'todayLogins' => LoginLog::where('logged_in_at', '>=', now()->startOfDay())->count(),
            'uniqueUsersLoggedIn' => LoginLog::distinct()->count('user_id'),
            'logs' => $logs,
        ]);
    }
}
