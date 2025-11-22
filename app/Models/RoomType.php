<?php
namespace App\Models;

use App\Models\GalleryCategory;
use App\Models\GalleryItem;
use App\Models\RoomTypePackage;
use App\Models\RoomTypeAllotment;

use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    protected $fillable = [
        'name',
        'description',
        'base_price',
        'max_guest',
        'size',
        'bed_type',
        'image_url',
        'is_active',
        'allow_bed_preference',
    ];

    public function packages()
    {
        return $this->hasMany(RoomTypePackage::class);
    }

    public function allotments()
    {
        return $this->hasMany(RoomTypeAllotment::class);
    }

    // === relasi ke galeri ===
    public function galleryCategories()
    {
        return $this->hasMany(GalleryCategory::class, 'room_type_id');
    }

    public function galleryItems()
    {
        return $this->hasMany(GalleryItem::class, 'room_type_id');
    }
}