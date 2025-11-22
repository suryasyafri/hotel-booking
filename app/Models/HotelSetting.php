<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelSetting extends Model
{
    use HasFactory;

    protected $table = 'hotel_settings';
    public $timestamps = false; // di tabel cuma ada updated_at manual

    protected $guarded = [];

    protected static $cache = [];

    public static function get(string $key, $default = null)
    {
        if (array_key_exists($key, static::$cache)) {
            return static::$cache[$key];
        }

        $row = static::where('key', $key)->first();

        if (!$row) {
            static::$cache[$key] = $default;
            return $default;
        }

        static::$cache[$key] = $row->value;
        return $row->value;
    }
}
