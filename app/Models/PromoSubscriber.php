<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromoSubscriber extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'preferred_channel',
        'is_active',
        'accepts_promo',
        'source',
    ];

    protected $casts = [
        'is_active'     => 'boolean',
        'accepts_promo' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where('accepts_promo', true);
    }

    public function scopeChannel($query, string $channel)
    {
        return $query->where('preferred_channel', $channel);
    }
}
