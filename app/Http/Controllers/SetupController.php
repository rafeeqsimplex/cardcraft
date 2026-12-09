<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;

/**
 * One-time setup for hosts without SSH. Only active while SETUP_TOKEN is set in .env;
 * remove SETUP_TOKEN afterwards to disable it.
 */
class SetupController extends Controller
{
    public function run(string $token)
    {
        $expected = (string) env('SETUP_TOKEN', '');
        abort_unless($expected !== '' && hash_equals($expected, $token), 404);

        Artisan::call('migrate', ['--force' => true, '--seed' => true]);
        Artisan::call('config:clear');
        return response('<pre>' . e(Artisan::output()) . "\nDone. Now remove SETUP_TOKEN from .env.</pre>");
    }
}
