<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->unsignedInteger('id', true);
            $t->string('name', 120);
            $t->string('email', 190)->unique();
            $t->string('password_hash', 255);
            $t->string('role', 10)->default('user')->index();
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('login_count')->default(0);
            $t->dateTime('last_login_at')->nullable();
            $t->string('remember_token', 100)->nullable();
            $t->dateTime('created_at')->useCurrent();
        });

        Schema::create('cards', function (Blueprint $t) {
            $t->unsignedInteger('id', true);
            $t->unsignedInteger('user_id')->index();
            $t->string('slug', 120)->unique();
            $t->string('business_name', 160);
            $t->string('owner_name', 120)->nullable();
            $t->string('designation', 120)->nullable();
            $t->string('category', 100)->nullable();
            $t->string('tagline', 255)->nullable();
            $t->text('about_us')->nullable();
            $t->string('years_experience', 40)->nullable();
            $t->string('logo_path', 255)->nullable();
            $t->string('cover_path', 255)->nullable();
            $t->string('phone_primary', 40)->nullable();
            $t->string('phone_secondary', 40)->nullable();
            $t->string('whatsapp_number', 40)->nullable();
            $t->string('whatsapp_message', 255)->nullable()->default('Hi, I saw your Digital Visiting Card and would like to connect!');
            $t->string('email', 190)->nullable();
            $t->string('website', 255)->nullable();
            $t->text('address')->nullable();
            $t->string('map_url', 500)->nullable();
            $t->longText('social_links')->nullable();
            $t->longText('business_hours')->nullable();
            $t->string('upi_id', 120)->nullable();
            $t->text('bank_details')->nullable();
            $t->string('payment_qr_path', 255)->nullable();
            $t->string('theme_color', 30)->default('indigo');
            $t->string('default_mode', 10)->default('light');
            $t->boolean('is_published')->default(true)->index();
            $t->unsignedInteger('total_views')->default(0);
            $t->dateTime('created_at')->useCurrent();
            $t->dateTime('updated_at')->useCurrent();
            $t->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::create('card_gallery', function (Blueprint $t) {
            $t->unsignedInteger('id', true);
            $t->unsignedInteger('card_id');
            $t->string('image_path', 255);
            $t->string('caption', 200)->nullable();
            $t->integer('sort_order')->default(0);
            $t->dateTime('created_at')->useCurrent();
            $t->index(['card_id', 'sort_order']);
            $t->foreign('card_id')->references('id')->on('cards')->cascadeOnDelete();
        });

        Schema::create('card_videos', function (Blueprint $t) {
            $t->unsignedInteger('id', true);
            $t->unsignedInteger('card_id');
            $t->string('title', 180)->nullable();
            $t->string('youtube_url', 300);
            $t->string('youtube_id', 32);
            $t->integer('sort_order')->default(0);
            $t->dateTime('created_at')->useCurrent();
            $t->index(['card_id', 'sort_order']);
            $t->foreign('card_id')->references('id')->on('cards')->cascadeOnDelete();
        });

        Schema::create('card_services', function (Blueprint $t) {
            $t->unsignedInteger('id', true);
            $t->unsignedInteger('card_id');
            $t->string('title', 160);
            $t->string('price', 60)->nullable();
            $t->text('description')->nullable();
            $t->string('image_path', 255)->nullable();
            $t->integer('sort_order')->default(0);
            $t->dateTime('created_at')->useCurrent();
            $t->index(['card_id', 'sort_order']);
            $t->foreign('card_id')->references('id')->on('cards')->cascadeOnDelete();
        });

        Schema::create('card_enquiries', function (Blueprint $t) {
            $t->unsignedInteger('id', true);
            $t->unsignedInteger('card_id');
            $t->string('sender_name', 120);
            $t->string('sender_phone', 40);
            $t->string('sender_email', 190)->nullable();
            $t->text('message');
            $t->boolean('is_read')->default(false);
            $t->dateTime('created_at')->useCurrent();
            $t->index(['card_id', 'created_at']);
            $t->foreign('card_id')->references('id')->on('cards')->cascadeOnDelete();
        });

        Schema::create('card_analytics', function (Blueprint $t) {
            $t->unsignedBigInteger('id', true);
            $t->unsignedInteger('card_id');
            $t->string('event_type', 20)->default('view');
            $t->string('visitor_hash', 64);
            $t->string('ip_address', 45)->nullable();
            $t->string('user_agent', 255)->nullable();
            $t->string('referrer', 255)->nullable();
            $t->string('source', 20)->nullable();
            $t->dateTime('created_at')->useCurrent();
            $t->index(['card_id', 'event_type', 'created_at']);
            $t->index(['card_id', 'visitor_hash', 'created_at']);
            $t->foreign('card_id')->references('id')->on('cards')->cascadeOnDelete();
        });

        Schema::create('login_logs', function (Blueprint $t) {
            $t->unsignedBigInteger('id', true);
            $t->unsignedInteger('user_id');
            $t->string('ip_address', 45)->nullable();
            $t->string('user_agent', 255)->nullable();
            $t->dateTime('logged_in_at')->useCurrent();
            $t->index(['user_id', 'logged_in_at']);
            $t->index('logged_in_at');
            $t->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::create('sessions', function (Blueprint $t) {
            $t->string('id')->primary();
            $t->unsignedInteger('user_id')->nullable()->index();
            $t->string('ip_address', 45)->nullable();
            $t->text('user_agent')->nullable();
            $t->longText('payload');
            $t->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        foreach (['sessions','login_logs','card_analytics','card_enquiries','card_services','card_videos','card_gallery','cards','users'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
