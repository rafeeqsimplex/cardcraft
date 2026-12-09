<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public $timestamps = false;
    protected $guarded = [];
    protected $hidden = ['password_hash', 'remember_token'];
    protected $casts = ['is_active' => 'boolean', 'last_login_at' => 'datetime', 'created_at' => 'datetime'];

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function cards()
    {
        return $this->hasMany(Card::class);
    }

    public function card()
    {
        return $this->hasOne(Card::class)->oldestOfMany();
    }
}
