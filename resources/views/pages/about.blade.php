@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    <div class="space-y-8">
        {{-- HERO --}}
        <section class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
            <div class="grid md:grid-cols-2 gap-6 items-center">
                <div>
                    <p class="text-xs font-semibold tracking-wide text-blue-600 uppercase mb-2">
                        Tentang Kami
                    </p>
                    <h1 class="text-2xl md:text-3xl font-bold text-slate-900 mb-3">
                        Selamat datang di <span class="text-blue-600">{{ $hotelName }}</span>
                    </h1>
                    <p class="text-sm text-slate-600 leading-relaxed mb-3">
                        {{ $hotelName }} adalah hotel yang dirancang untuk perjalanan bisnis maupun liburan,
                        dengan fokus pada kenyamanan, kebersihan, dan pelayanan yang ramah.
                        Lokasi yang strategis memudahkan tamu menjangkau pusat kota, area kuliner,
                        maupun tempat-tempat menarik di sekitarnya.
                    </p>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Melalui sistem reservasi online ini, Anda dapat mengecek ketersediaan kamar
                        dan melakukan pemesanan kapan saja, tanpa perlu menelepon atau datang langsung.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="{{ route('booking.index') }}"
                           class="inline-flex items-center px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                            Pesan Kamar Sekarang
                        </a>
                        <a href="{{ route('rooms.index') }}"
                           class="inline-flex items-center px-4 py-2 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50">
                            Lihat Tipe Kamar
                        </a>
                    </div>
                </div>

                <div class="hidden md:block">
                    <div class="aspect-video rounded-2xl bg-gradient-to-br from-blue-50 to-slate-100 border border-dashed border-slate-300 flex items-center justify-center">
                        <div class="text-center px-6">
                            <div class="text-xs font-semibold text-slate-500 mb-2">
                                Ilustrasi / Foto Hotel
                            </div>
                            <p class="text-[11px] text-slate-400">
                                Area ini bisa diganti dengan foto fasad hotel, lobby, atau area favorit tamu.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- HIGHLIGHT KENAPA MEMILIH HOTEL --}}
        <section class="grid md:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <h2 class="text-sm font-semibold text-slate-900 mb-1">
                    Lokasi Strategis
                </h2>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Dekat dengan pusat kota, pusat perbelanjaan, dan akses transportasi umum,
                    sehingga memudahkan mobilitas selama menginap.
                </p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <h2 class="text-sm font-semibold text-slate-900 mb-1">
                    Nyaman & Bersih
                </h2>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Setiap kamar dibersihkan secara rutin dengan standar kebersihan hotel,
                    dilengkapi fasilitas pendukung untuk istirahat yang maksimal.
                </p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <h2 class="text-sm font-semibold text-slate-900 mb-1">
                    Pelayanan Ramah
                </h2>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Tim front office dan housekeeping siap membantu kebutuhan Anda,
                    mulai dari check-in hingga check-out.
                </p>
            </div>
        </section>

        {{-- INFO SINGKAT LAIN (PAKAI HOTEL SETTING) --}}
        <section class="grid md:grid-cols-3 gap-4">
            {{-- Jam Operasional --}}
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <h3 class="text-xs font-semibold text-slate-700 mb-2 uppercase tracking-wide">
                    Jam Operasional
                </h3>
                <p class="text-xs text-slate-600">
                    Check-in: 14.00 WIB<br>
                    Check-out: 12.00 WIB<br>
                    Resepsionis: 24 jam
                </p>
            </div>

            {{-- Kontak (dinamis) --}}
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <h3 class="text-xs font-semibold text-slate-700 mb-2 uppercase tracking-wide">
                    Kontak
                </h3>
                <p class="text-xs text-slate-600">
                    @if (!empty($hotelPhone))
                        Telp: {{ $hotelPhone }}<br>
                    @endif
                    @if (!empty($hotelEmail))
                        Email: {{ $hotelEmail }}<br>
                    @endif
                    @if (empty($hotelPhone) && empty($hotelEmail))
                        Informasi kontak dapat diisi melalui pengaturan hotel di admin.
                    @endif
                </p>
            </div>

            {{-- Alamat (dinamis) --}}
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <h3 class="text-xs font-semibold text-slate-700 mb-2 uppercase tracking-wide">
                    Alamat
                </h3>
                <p class="text-xs text-slate-600">
                    @if (!empty($hotelAddress))
                        {{ $hotelAddress }}
                    @else
                        Alamat hotel dapat diatur melalui menu pengaturan hotel di admin.
                    @endif
                </p>
            </div>
        </section>
    </div>
@endsection
