<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

    class RoomTypePackage extends Model
    {
        protected $fillable = [
        'room_type_id',
        'name',
        'description',
        'base_price_total',
        'publish_price_total',
        'selling_price_total',
        'includes_breakfast',
        'promo_label',
        'min_nights',
        'max_nights',
        'valid_from',
        'valid_until',
        'is_active',
    ];

    protected $casts = [
        'includes_breakfast' => 'boolean',
        'is_active'          => 'boolean',
        'valid_from'         => 'date',
        'valid_until'        => 'date',
    ];


    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }
}
