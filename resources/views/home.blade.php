@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- SECTION HERO + FORM BOOKING CEPAT --}}
    <div class="max-w-6xl mx-auto mt-4 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
            {{-- Kiri: teks & highlight --}}
            <div class="flex flex-col justify-center">
                <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mb-3">
                    Selamat datang di Hotel Anda
                </h1>
                <p class="text-sm md:text-base text-slate-600 mb-4">
                    Pesan kamar dengan mudah, lihat ketersediaan secara real-time,
                    dan nikmati harga promo langsung dari hotel tanpa biaya tambahan tersembunyi.
                </p>

                <div class="flex flex-wrap gap-3 text-xs text-slate-500">
                    <div class="inline-flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Reservasi tanpa kartu kredit (bayar di hotel)</span>
                    </div>
                    <div class="inline-flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                        <span>Konfirmasi dikirim via email</span>
                    </div>
                </div>
            </div>

            {{-- Kanan: form booking cepat --}}
            <div>
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 px-4 py-5">
                    <h2 class="text-lg font-semibold text-slate-800 mb-3">
                        Cari Kamar
                    </h2>

                    {{-- Form GET ke /booking/search --}}
                    <form method="GET" action="{{ route('booking.search') }}" class="space-y-3 text-sm">
                        @php
                            $today = \Carbon\Carbon::today()->toDateString();
                        @endphp

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">
                                    Check-in
                                </label>
                                <input type="date"
                                       name="check_in"
                                       value="{{ old('check_in', $checkIn) }}"
                                       min="{{ $today }}"
                                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/60 focus:border-blue-500">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">
                                    Check-out
                                </label>
                                <input type="date"
                                       name="check_out"
                                       value="{{ old('check_out', $checkOut) }}"
                                       min="{{ $today }}"
                                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/60 focus:border-blue-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">
                                Jumlah tamu
                            </label>
                            <input type="number"
                                   name="guests"
                                   min="1"
                                   value="{{ old('guests', $guests ?? 1) }}"
                                   class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/60 focus:border-blue-500">
                        </div>

                        <div class="pt-1 flex gap-2">
                            <button type="submit"
                                    class="inline-flex justify-center items-center px-4 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 w-full">
                                Cari kamar
                            </button>
                        </div>

                        <p class="text-[11px] text-slate-500 mt-1">
                            Harga yang ditampilkan di hasil pencarian adalah harga dasar (sebelum pajak & service).
                            Total akhir akan muncul di halaman konfirmasi reservasi.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION KAMAR UNGGULAN --}}
    <div class="max-w-6xl mx-auto mb-10">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-xl font-semibold text-slate-900">
                Tipe Kamar Unggulan
            </h2>
            <a href="{{ route('rooms.index') }}"
               class="text-xs font-medium text-blue-600 hover:text-blue-700">
                Lihat semua kamar &rarr;
            </a>
        </div>

        @if ($featuredRoomTypes->isEmpty())
            <p class="text-sm text-slate-500">
                Belum ada tipe kamar yang diaktifkan di sistem.
            </p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($featuredRoomTypes as $room)
                    @php
                        $cheapestPackage = $room->packages->sortBy('selling_price_total')->first();
                    @endphp

                    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden flex flex-col">
                        {{-- Gambar kamar --}}
                        @php
                            $thumb = null;
                            if ($room->galleryItems && $room->galleryItems->count()) {
                                $firstImage = $room->galleryItems->first(function ($item) {
                                    return $item->isImage() && $item->image_path;
                                });
                                if ($firstImage) {
                                    $thumb = asset('storage/' . $firstImage->image_path);
                                }
                            }
                        @endphp

                        @if ($thumb)
                            <div class="h-40 overflow-hidden">
                                <img src="{{ $thumb }}"
                                     alt="{{ $room->name }}"
                                     class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="h-40 bg-slate-100 flex items-center justify-center text-xs text-slate-400">
                                Tidak ada foto kamar
                            </div>
                        @endif

                        <div class="flex-1 flex flex-col px-4 py-3">
                            <h3 class="text-sm font-semibold text-slate-900 mb-1">
                                {{ $room->name }}
                            </h3>
                            <p class="text-[11px] text-slate-500 mb-2">
                                Max {{ $room->max_guest }} tamu
                                @if ($room->bed_type)
                                    &middot; {{ $room->bed_type }}
                                @endif
                                @if ($room->size)
                                    &middot; {{ $room->size }}
                                @endif
                            </p>

                            @if ($cheapestPackage)
                                <p class="text-[11px] text-slate-500">
                                    Mulai dari:
                                </p>
                                <p class="text-base font-bold text-slate-900 mb-1">
                                    Rp {{ number_format($cheapestPackage->selling_price_total, 0, ',', '.') }}
                                    <span class="text-[11px] font-normal text-slate-500">/ malam</span>
                                </p>
                                @if ($cheapestPackage->includes_breakfast)
                                    <p class="text-[11px] text-emerald-600 font-medium mb-1">
                                        Termasuk sarapan
                                    </p>
                                @endif
                            @else
                                <p class="text-[11px] text-red-500 mb-1">
                                    Belum ada paket harga untuk kamar ini.
                                </p>
                            @endif

                            <p class="text-[11px] text-slate-500 line-clamp-2 mb-3">
                                {{ $room->description ?? 'Kamar nyaman dengan fasilitas standar hotel.' }}
                            </p>

                            <div class="mt-auto flex gap-2">
                                <a href="{{ route('rooms.show', $room->id) }}"
                                   class="inline-flex flex-1 justify-center items-center px-3 py-1.5 rounded-md border border-slate-300 text-[11px] font-medium text-slate-700 hover:bg-slate-50">
                                    Lihat detail
                                </a>

                                <a href="{{ route('booking.form', ['room_type_id' => $room->id]) }}"
                                   class="inline-flex flex-1 justify-center items-center px-3 py-1.5 rounded-md bg-blue-600 text-white text-[11px] font-medium hover:bg-blue-700">
                                    Pesan sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- SECTION LINK GALERI --}}
    <div class="max-w-6xl mx-auto mb-10">
        <div class="bg-slate-900 rounded-2xl px-5 py-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold text-white mb-1">
                    Lihat suasana hotel sebelum menginap
                </h2>
                <p class="text-xs text-slate-200">
                    Jelajahi foto-foto kamar, lobby, restoran, dan fasilitas lainnya di galeri hotel.
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('gallery.index') }}"
                   class="inline-flex items-center px-4 py-2 rounded-md bg-white text-slate-900 text-xs font-semibold hover:bg-slate-100">
                    Buka galeri hotel
                </a>
            </div>
        </div>
    </div>
@endsection
