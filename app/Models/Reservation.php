<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'reservation_code',
        'locale',
        'user_id',
        'guest_id',
        'room_type_id',
        'room_type_package_id',
        'room_quantity',

        'package_name_snapshot',

        'publish_price_per_night',
        'base_price_per_night',
        'final_price_per_night',

        'check_in_date',
        'check_out_date',
        'nights',

        'adult_count',
        'child_count',
        'bed_preference',

        'subtotal',
        'discount_amount',
        'tax_amount',
        'service_charge_amount',
        'final_price',

        'status_reservation',
        'booking_source',

        'arrival_time',
        'special_request',
        'internal_note',

        'payment_method',
        'payment_status',

        'hold_until',
        'proof_file',

        'client_ip',
        'user_agent',
    ];

    protected $casts = [
        'check_in_date'  => 'date',
        'check_out_date' => 'date',
    ];

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    public function package()
    {
        return $this->belongsTo(RoomTypePackage::class, 'room_type_package_id');
    }

    public function dates()
    {
        return $this->hasMany(ReservationDate::class);
    }
}
