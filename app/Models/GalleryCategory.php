<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'room_type_id',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function items()
    {
        return $this->hasMany(GalleryItem::class)
            ->orderBy('display_order')
            ->orderBy('id');
    }

    public function activeItems()
    {
        return $this->items()->where('is_active', true);
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }
}
