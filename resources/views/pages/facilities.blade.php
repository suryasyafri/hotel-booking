@extends('layouts.app')

@section('title', 'Fasilitas')

@section('content')
    <div class="space-y-8">
        {{-- HEADER --}}
        <section class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900 mb-2">
                Fasilitas di {{ $hotelName }}
            </h1>
            <p class="text-sm text-slate-600 max-w-2xl">
                Kami menyediakan berbagai fasilitas untuk mendukung kenyamanan, keamanan, dan produktivitas Anda
                selama menginap. Berikut rangkuman fasilitas yang tersedia di kamar dan area hotel.
            </p>
        </section>

        @php
            $facilityGroups = [
                'Kenyamanan di Kamar' => [
                    ['icon' => '❄️', 'name' => 'Air Conditioning',           'desc' => 'Setiap kamar dilengkapi AC agar suhu ruangan tetap nyaman.'],
                    ['icon' => '🛏️', 'name' => 'Bed Sheets',                 'desc' => 'Seprai lembut dan bersih yang diganti secara berkala.'],
                    ['icon' => '🛏️', 'name' => 'Linen and Blanket',          'desc' => 'Selimut dan linen berkualitas untuk istirahat yang maksimal.'],
                    ['icon' => '🪟', 'name' => 'Balcony',                    'desc' => 'Beberapa kamar memiliki balkon untuk menikmati pemandangan sekitar.'],
                    ['icon' => '🪑', 'name' => 'Desk',                       'desc' => 'Meja dan kursi untuk bekerja atau menulis.'],
                    ['icon' => '💻', 'name' => 'Working Table',              'desc' => 'Area kerja yang nyaman untuk tamu bisnis.'],
                    ['icon' => '🛋️', 'name' => 'Sofa',                       'desc' => 'Tempat duduk tambahan di dalam kamar.'],
                    ['icon' => '🛏️', 'name' => 'Sofa Bed',                   'desc' => 'Sebagian kamar menyediakan sofa bed untuk tamu tambahan.'],
                    ['icon' => '📺', 'name' => 'Smart TV',                   'desc' => 'Smart TV dengan pilihan channel hiburan.'],
                    ['icon' => '📡', 'name' => 'Satellite TV',               'desc' => 'Saluran TV satelit untuk tayangan internasional dan lokal.'],
                    ['icon' => '🚭', 'name' => 'No Smoking Room',            'desc' => 'Kamar bebas rokok demi kenyamanan tamu.'],
                    ['icon' => '👕', 'name' => 'Wardrobe',                   'desc' => 'Lemari pakaian untuk menyimpan pakaian dan barang pribadi.'],
                    ['icon' => '🪝', 'name' => 'Hanger',                     'desc' => 'Gantungan pakaian tersedia di lemari atau area khusus.'],
                    ['icon' => '📞', 'name' => 'Telephone',                  'desc' => 'Telepon kamar untuk menghubungi resepsionis atau layanan kamar.'],
                    ['icon' => '🎁', 'name' => 'Amenities',                  'desc' => 'Perlengkapan standar kamar seperti sandal, sikat gigi, dan lainnya (menyesuaikan kebijakan hotel).'],
                ],

                'Kamar Mandi & Perlengkapan' => [
                    ['icon' => '🚿', 'name' => 'Hot and Cold Shower',        'desc' => 'Shower dengan pilihan air panas dan dingin.'],
                    ['icon' => '🚿', 'name' => 'Shower',                     'desc' => 'Kamar mandi dilengkapi area shower yang bersih.'],
                    ['icon' => '🧴', 'name' => 'Bathroom Amenities',         'desc' => 'Perlengkapan mandi seperti sabun, sampo, dan lainnya.'],
                    ['icon' => '🚽', 'name' => 'Private Bathroom',           'desc' => 'Setiap kamar memiliki kamar mandi dalam.'],
                    ['icon' => '🚰', 'name' => 'Sink',                       'desc' => 'Wastafel bersih untuk keperluan mandi dan cuci tangan.'],
                    ['icon' => '🧴', 'name' => 'Toiletries',                 'desc' => 'Perlengkapan mandi tambahan sesuai standar hotel.'],
                    ['icon' => '🧻', 'name' => 'Towel',                      'desc' => 'Handuk bersih yang diganti secara berkala.'],
                    ['icon' => '🥿', 'name' => 'Slippers',                   'desc' => 'Sandal kamar untuk kenyamanan tamu.'],
                    ['icon' => '🗑️', 'name' => 'Trash Cans',                'desc' => 'Tempat sampah di kamar dan kamar mandi.'],
                    ['icon' => '💇‍♀️', 'name' => 'Hairdryer',              'desc' => 'Pengering rambut tersedia di kamar atau berdasarkan permintaan.'],
                ],

                'Makanan & Minuman' => [
                    ['icon' => '☕', 'name' => 'Coffee and Tea Maker',       'desc' => 'Fasilitas untuk membuat kopi dan teh di dalam kamar.'],
                    ['icon' => '🔌', 'name' => 'Electric Kettle',            'desc' => 'Ketel listrik untuk air panas kapan saja.'],
                    ['icon' => '🥛', 'name' => 'Complimentary Bottled Water','desc' => 'Air mineral kemasan gratis di kamar.'],
                    ['icon' => '💧', 'name' => 'Mineral Water',              'desc' => 'Air minum tersedia sesuai standar hotel.'],
                    ['icon' => '🥤', 'name' => 'Complimentary Drink',        'desc' => 'Minuman selamat datang atau minuman gratis tertentu.'],
                    ['icon' => '🍹', 'name' => 'Welcome Drink',              'desc' => 'Minuman selamat datang saat check-in (jika tersedia).'],
                    ['icon' => '🍽️', 'name' => 'Dining Area',               'desc' => 'Area makan di hotel untuk sarapan atau makan lainnya.'],
                    ['icon' => '🍴', 'name' => 'Dining Table',               'desc' => 'Meja makan di kamar atau area tertentu.'],
                    ['icon' => '🍽️', 'name' => 'Cutleries',                 'desc' => 'Peralatan makan (sendok, garpu, pisau) sesuai kebutuhan.'],
                    ['icon' => '🥤', 'name' => 'Water Dispenser',            'desc' => 'Dispenser air di area tertentu hotel (jika tersedia).'],
                    ['icon' => '🍱', 'name' => 'Food and Beverage',          'desc' => 'Layanan makanan dan minuman dari restoran atau room service.'],
                ],

                'Layanan Hotel & Kenyamanan Tambahan' => [
                    ['icon' => '🕒', 'name' => '24 Hours Front Desk',        'desc' => 'Layanan resepsionis 24 jam untuk check-in/check-out dan informasi.'],
                    ['icon' => '🧹', 'name' => 'Daily Cleaning Service',     'desc' => 'Kamar dibersihkan setiap hari (atau sesuai kebijakan hotel).'],
                    ['icon' => '🧺', 'name' => 'Laundry Service',            'desc' => 'Layanan cuci dan setrika pakaian (berbayar).'],
                    ['icon' => '🛎️', 'name' => 'Room Service',              'desc' => 'Pesan makanan/minuman langsung ke kamar (jam layanan menyesuaikan).'],
                    ['icon' => '🛏️', 'name' => 'Extrabed',                  'desc' => 'Tempat tidur tambahan berdasarkan permintaan dan ketersediaan.'],
                    ['icon' => '⏰', 'name' => 'Wake Up Service',            'desc' => 'Layanan pengingat bangun pagi melalui resepsionis/telepon.'],
                    ['icon' => '🧺', 'name' => 'Cold Towel Upon Arrival',    'desc' => 'Handuk dingin sebagai penyegar ketika tamu tiba (jika disediakan).'],
                    ['icon' => '📶', 'name' => 'Free WiFi',                  'desc' => 'Akses internet nirkabel gratis di kamar dan area umum.'],
                ],

                'Keamanan & Kebersihan' => [
                    ['icon' => '📹', 'name' => 'CCTV',                       'desc' => 'Kamera pengawas di area publik untuk keamanan tamu.'],
                    ['icon' => '🛡️', 'name' => 'Security 24 Hours',         'desc' => 'Petugas keamanan yang berjaga selama 24 jam.'],
                    ['icon' => '🔐', 'name' => 'Safe Deposit Box',           'desc' => 'Brankas untuk menyimpan barang berharga (di kamar atau resepsionis).'],
                    ['icon' => '🧴', 'name' => 'Hand sanitiser',             'desc' => 'Hand sanitiser di beberapa titik area hotel (jika disediakan).'],
                ],
            ];
        @endphp

        @foreach ($facilityGroups as $groupName => $items)
            <section>
                <h2 class="text-sm font-semibold text-slate-900 mb-2">
                    {{ $groupName }}
                </h2>
                <div class="grid md:grid-cols-3 gap-4">
                    @foreach ($items as $item)
                        <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center">
                                    <span class="text-lg">{{ $item['icon'] }}</span>
                                </div>
                                <h3 class="text-xs font-semibold text-slate-900">
                                    {{ $item['name'] }}
                                </h3>
                            </div>
                            @if (!empty($item['desc']))
                                <p class="text-[11px] text-slate-600 leading-relaxed">
                                    {{ $item['desc'] }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
@endsection
