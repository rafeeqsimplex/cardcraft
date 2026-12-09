<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function gallery()
    {
        return $this->hasMany(CardGallery::class)->orderBy('sort_order')->orderByDesc('id');
    }

    public function videos()
    {
        return $this->hasMany(CardVideo::class)->orderBy('sort_order')->orderByDesc('id');
    }

    public function services()
    {
        return $this->hasMany(CardService::class)->orderBy('sort_order')->orderByDesc('id');
    }

    public function enquiries()
    {
        return $this->hasMany(CardEnquiry::class)->orderByDesc('id');
    }
}
