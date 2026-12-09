<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\LoginLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login', ['error' => session('login_error', ''), 'emailVal' => old('email', '')]);
    }

    public function login(Request $request)
    {
        $email = strtolower(trim((string) $request->input('email')));
        $password = (string) $request->input('password');
        $throttleKey = 'login|' . $request->ip() . '|' . $email;

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $mins = max(1, (int) ceil(RateLimiter::availableIn($throttleKey) / 60));
            return back()->withInput(['email' => $email])->with('login_error', "Too many login attempts. Please try again in $mins minute(s).");
        }
        if ($email === '' || $password === '') {
            return back()->withInput(['email' => $email])->with('login_error', 'Please enter your email and password.');
        }

        $user = User::where('email', $email)->first();
        if (!$user || !password_verify($password, $user->password_hash)) {
            RateLimiter::hit($throttleKey, 300);
            return back()->withInput(['email' => $email])->with('login_error', 'Invalid email or password.');
        }
        if (!$user->is_active) {
            return back()->withInput(['email' => $email])->with('login_error', 'Your account is currently suspended. Please contact support.');
        }

        RateLimiter::clear($throttleKey);
        $this->startSession($request, $user);
        set_flash('success', 'Welcome back, ' . $user->name . '!');
        return redirect($user->role === 'admin' ? '/admin' : '/dashboard');
    }

    private function startSession(Request $request, User $user): void
    {
        Auth::login($user);
        $request->session()->regenerate();
        $user->forceFill(['login_count' => $user->login_count + 1, 'last_login_at' => now()])->save();
        LoginLog::create([
            'user_id'      => $user->id,
            'ip_address'   => substr((string) $request->ip(), 0, 45),
            'user_agent'   => substr((string) $request->userAgent(), 0, 255),
            'logged_in_at' => now(),
        ]);
    }

    public function showRegister()
    {
        return view('auth.register', [
            'error' => session('register_error', ''),
            'form'  => [
                'name' => old('name', ''), 'business_name' => old('business_name', ''),
                'email' => old('email', ''), 'phone' => old('phone', ''),
            ],
        ]);
    }

    public function register(Request $request)
    {
        $keep = $request->only('name', 'business_name', 'email', 'phone');
        $key = 'register|' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 10)) {
            return back()->withInput($keep)->with('register_error', 'Too many sign-ups from this network. Please try again later.');
        }
        RateLimiter::hit($key, 3600);

        // Honeypot: real users never fill this hidden field
        if ($request->filled('company_website')) {
            return redirect('/');
        }

        $name = trim((string) $request->input('name'));
        $business = trim((string) $request->input('business_name'));
        $email = strtolower(trim((string) $request->input('email')));
        $phone = trim((string) $request->input('phone'));
        $password = (string) $request->input('password');

        if ($name === '' || $business === '' || $email === '' || strlen($password) < 8) {
            return back()->withInput($keep)->with('register_error', 'Please fill all required fields (password must be at least 8 characters).');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput($keep)->with('register_error', 'Please enter a valid email address.');
        }
        if (User::where('email', $email)->exists()) {
            return back()->withInput($keep)->with('register_error', 'An account with this email already exists. Please log in.');
        }

        try {
            $user = DB::transaction(function () use ($name, $business, $email, $phone, $password) {
                $user = User::create([
                    'name' => substr($name, 0, 120), 'email' => substr($email, 0, 190),
                    'password_hash' => Hash::make($password), 'role' => 'user', 'is_active' => 1,
                    'created_at' => now(),
                ]);
                Card::create([
                    'user_id' => $user->id, 'slug' => unique_slug($business),
                    'business_name' => substr($business, 0, 160), 'owner_name' => substr($name, 0, 120),
                    'phone_primary' => substr($phone, 0, 40), 'whatsapp_number' => substr($phone, 0, 40),
                    'email' => substr($email, 0, 190), 'business_hours' => json_encode(default_business_hours()),
                    'theme_color' => 'indigo', 'default_mode' => 'light', 'is_published' => 1,
                ]);
                return $user;
            });
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput($keep)->with('register_error', 'Could not create account. Please try again.');
        }

        $this->startSession($request, $user);
        set_flash('success', 'Your Digital Visiting Card is live! Customize your logo, gallery, videos, and details below.');
        return redirect('/dashboard/edit-card');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
