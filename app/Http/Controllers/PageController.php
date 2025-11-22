<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HotelSetting;

class PageController extends Controller
{
    public function about()
    {
        $hotelName    = HotelSetting::get('hotel_name', 'Nama Hotel');
        $hotelAddress = HotelSetting::get('hotel_address', '');
        $hotelPhone   = HotelSetting::get('hotel_phone', '');
        $hotelEmail   = HotelSetting::get('hotel_email_reservation', '');

        return view('pages.about', compact(
            'hotelName',
            'hotelAddress',
            'hotelPhone',
            'hotelEmail'
        ));
    }

    public function facilities()
    {
        $hotelName = HotelSetting::get('hotel_name', 'Nama Hotel');

        // Untuk sekarang hard-coded, nanti bisa dibuat dinamis dari DB
        $facilities = [
            [
                'name' => 'Kamar Nyaman & Bersih',
                'icon' => '🛏️',
                'desc' => 'Kamar dengan desain minimalis, AC, TV, kamar mandi dalam, dan linen yang selalu bersih.',
            ],
            [
                'name' => 'Restoran & Breakfast Area',
                'icon' => '🍽️',
                'desc' => 'Area makan yang nyaman untuk sarapan dan makan malam, cocok untuk keluarga maupun tamu bisnis.',
            ],
            [
                'name' => 'Ruang Meeting',
                'icon' => '👔',
                'desc' => 'Beberapa ruang meeting dengan proyektor dan sound system untuk kebutuhan bisnis dan presentasi.',
            ],
            [
                'name' => 'Wi-Fi Berkecepatan Tinggi',
                'icon' => '📶',
                'desc' => 'Akses internet gratis di seluruh area hotel, mendukung tamu yang bekerja maupun bersantai.',
            ],
            [
                'name' => 'Parkir Luas',
                'icon' => '🚗',
                'desc' => 'Area parkir yang cukup untuk mobil dan motor, dengan keamanan yang terpantau.',
            ],
            [
                'name' => 'Resepsionis 24 Jam',
                'icon' => '🕒',
                'desc' => 'Layanan front office 24 jam untuk proses check-in, check-out, dan kebutuhan tamu lainnya.',
            ],
        ];

        return view('pages.facilities', compact('hotelName', 'facilities'));
    }

    public function nearby()
    {
        $hotelName = HotelSetting::get('hotel_name', 'Nama Hotel');

        // Untuk sekarang contoh saja. Nanti ganti sesuai lokasi sebenarnya.
        $spots = [
            [
                'name'     => 'Mall Kota',
                'category' => 'Belanja & Hiburan',
                'distance' => '± 5 menit berkendara',
                'desc'     => 'Pusat perbelanjaan dengan tenant fashion, kuliner, dan bioskop.',
                // simpan gambar di public/images/nearby/mall-kota.jpg
                'image'    => 'storage/images/nearby/fireworks.jpg',
                // ganti dengan URL Google Maps asli
                'maps_url' => 'https://www.google.com/maps/place/Mall+Kota',
            ],
            [
                'name'     => 'Kawasan Kuliner Malam',
                'category' => 'Kuliner',
                'distance' => '± 8 menit berkendara',
                'desc'     => 'Deretan kuliner malam yang ramai dengan berbagai menu lokal.',
                'image'    => 'storage/images/nearby/sunset.png',
                'maps_url' => 'https://www.google.com/maps/place/Kawasan+Kuliner+Malam',
            ],
            [
                'name'     => 'Taman Kota / Alun-alun',
                'category' => 'Rekreasi',
                'distance' => '± 10 menit berkendara',
                'desc'     => 'Ruang terbuka hijau untuk berjalan santai, jogging, atau foto-foto.',
                'image'    => 'storage/images/nearby/taman-kota.jpg',
                'maps_url' => 'https://www.google.com/maps/place/Taman+Kota',
            ],
            [
                'name'     => 'Rumah Sakit 24 Jam',
                'category' => 'Fasilitas Publik',
                'distance' => '± 7 menit berkendara',
                'desc'     => 'Rumah sakit terdekat jika tamu membutuhkan pertolongan medis.',
                'image'    => 'storage/images/nearby/rumah-sakit.jpg',
                'maps_url' => 'https://www.google.com/maps/place/Rumah+Sakit+24+Jam',
            ],
            [
                'name'     => 'Stasiun / Terminal',
                'category' => 'Transportasi',
                'distance' => '± 15 menit berkendara',
                'desc'     => 'Akses menuju stasiun kereta atau terminal bus utama kota.',
                'image'    => 'storage/images/nearby/stasiun.jpg',
                'maps_url' => 'https://www.google.com/maps/place/Stasiun+Kota',
            ],
        ];

        return view('pages.nearby', compact('hotelName', 'spots'));
    }
}
