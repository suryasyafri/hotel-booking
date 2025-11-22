@extends('layouts.app')

@section('title', $roomType->name . ' - Room Detail')

@section('content')
    {{-- Link kembali --}}
    <a href="{{ route('rooms.index') }}"
       class="text-sm text-gray-600 hover:text-blue-600 inline-flex items-center mb-4">
        &larr; Kembali ke daftar kamar
    </a>

    @php
        // Hero image: pakai image_url dulu, kalau kosong ambil dari galeri
        $heroUrl = null;

        if (!empty($roomType->image_url)) {
            $heroUrl = $roomType->image_url;
        } else {
            foreach ($roomType->galleryCategories as $cat) {
                $img = $cat->activeItems->firstWhere('type', 'image');
                if ($img && $img->image_path) {
                    $heroUrl = asset('storage/' . $img->image_path);
                    break;
                }
            }
        }

        $cheapestPackage = $roomType->packages->sortBy('selling_price_total')->first();
    @endphp

    {{-- HERO IMAGE --}}
    @if ($heroUrl)
        <div class="mb-6 rounded-2xl overflow-hidden shadow-sm border border-gray-200">
            <img src="{{ $heroUrl }}"
                 alt="{{ $roomType->name }}"
                 class="w-full h-56 md:h-72 object-cover">
        </div>
    @endif

    <div class="grid gap-6 md:grid-cols-3">
        {{-- KONTEN UTAMA (INFO + GALERI) --}}
        <div class="md:col-span-2 space-y-6">
            {{-- Info kamar --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h1 class="text-2xl font-bold text-gray-800 mb-2">
                    {{ $roomType->name }}
                </h1>

                <div class="flex flex-wrap gap-4 text-sm text-gray-700 mb-4">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-blue-50 text-blue-600 text-xs font-semibold">
                            {{ $roomType->max_guest }}
                        </span>
                        <span>Maksimal tamu</span>
                    </div>

                    @if ($roomType->size)
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-gray-100 text-gray-700 text-xs font-semibold">
                                m²
                            </span>
                            <span>Luas: {{ $roomType->size }}</span>
                        </div>
                    @endif

                    @if ($roomType->bed_type)
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-emerald-50 text-emerald-600 text-xs font-semibold">
                                🛏
                            </span>
                            <span>Tempat tidur: {{ $roomType->bed_type }}</span>
                        </div>
                    @endif
                </div>

                @if ($roomType->description)
                    <h2 class="text-lg font-semibold text-gray-800 mb-1">
                        Deskripsi kamar
                    </h2>
                    <p class="text-sm text-gray-700 leading-relaxed">
                        {{ $roomType->description }}
                    </p>
                @endif
            </div>

            {{-- Galeri kamar --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h2 class="text-lg font-semibold text-gray-800 mb-3">
                    Foto &amp; Video Kamar
                </h2>

                @php $shown = false; @endphp

                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach ($roomType->galleryCategories as $cat)
                        @foreach ($cat->activeItems as $item)
                            @if ($item->isImage() && $item->image_path)
                                @php $shown = true; @endphp
                                <div class="border border-gray-200 rounded-lg overflow-hidden bg-gray-50">
                                    <img src="{{ asset('storage/' . $item->image_path) }}"
                                         alt="{{ $item->title }}"
                                         class="block w-full h-28 md:h-32 object-cover">
                                </div>
                            @elseif ($item->isVideo() && $item->video_url)
                                @php $shown = true; @endphp
                                <div class="border border-gray-200 rounded-lg overflow-hidden bg-black">
                                    <iframe
                                        src="{{ $item->video_url }}"
                                        class="w-full h-28 md:h-32"
                                        frameborder="0"
                                        allowfullscreen></iframe>
                                </div>
                            @endif
                        @endforeach
                    @endforeach
                </div>

                @if (! $shown)
                    <p class="text-sm text-gray-500 italic mt-2">
                        Belum ada galeri untuk kamar ini.
                    </p>
                @endif
            </div>
        </div>

        {{-- SIDEBAR HARGA & BOOKING --}}
        <div class="space-y-4">
            {{-- Ringkasan harga utama --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <h2 class="text-lg font-semibold text-gray-800 mb-3">
                    Tarif Kamar
                </h2>

                @if ($cheapestPackage)
                    <div class="mb-3">
                        <div class="text-xs text-gray-500 uppercase">
                            Mulai dari
                        </div>
                        <div class="text-2xl font-bold text-blue-600">
                            Rp {{ number_format($cheapestPackage->selling_price_total, 0, ',', '.') }}
                            <span class="text-sm text-gray-500 font-normal">/ malam</span>
                        </div>

                        @if ($cheapestPackage->includes_breakfast)
                            <div class="mt-1 text-xs text-green-600 font-semibold">
                                Termasuk sarapan
                            </div>
                        @endif

                        @if ($cheapestPackage->promo_label)
                            <div class="mt-1 inline-flex items-center px-2 py-1 rounded-full bg-orange-50 text-orange-700 text-xs font-semibold">
                                {{ $cheapestPackage->promo_label }}
                            </div>
                        @endif
                    </div>
                @else
                    <p class="text-sm text-gray-500 italic mb-3">
                        Harga belum tersedia. Silakan hubungi hotel untuk informasi tarif.
                    </p>
                @endif

                <p class="text-xs text-gray-500 mb-3">
                    Harga di atas adalah harga nett per malam, sudah termasuk pajak dan service sesuai kebijakan hotel.
                    Total akhir akan ditampilkan saat proses booking.
                </p>

                {{-- Tombol utama: pesan kamar ini (default ke paket termurah kalau ada) --}}
                <a href="{{ route('booking.form', [
                        'room_type_id' => $roomType->id,
                        'package_id'   => $cheapestPackage?->id,
                        'check_in'     => request('check_in'),
                        'check_out'    => request('check_out'),
                    ]) }}"
                    class="inline-flex items-center justify-center w-full px-4 py-2.5 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                    Pesan kamar ini
                </a>
            </div>

            {{-- Daftar paket harga lengkap --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <h2 class="text-lg font-semibold text-gray-800 mb-3">
                    Paket Harga
                </h2>

                @if ($roomType->packages->count())
                    <div class="space-y-3">
                        @foreach ($roomType->packages as $pkg)
                            <div class="border border-gray-200 rounded-lg p-3">
                                <div class="flex justify-between items-start gap-2">
                                    <div>
                                        <div class="font-semibold text-gray-800">
                                            {{ $pkg->name }}
                                        </div>
                                        @if ($pkg->includes_breakfast)
                                            <div class="text-xs text-green-600 font-semibold">
                                                Termasuk sarapan
                                            </div>
                                        @endif
                                        @if ($pkg->promo_label)
                                            <div class="mt-1 text-xs text-orange-600 font-semibold">
                                                {{ $pkg->promo_label }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="text-right">
                                        <div class="text-xs text-gray-500 uppercase">
                                            Harga nett
                                        </div>
                                        <div class="text-lg font-bold text-blue-600">
                                            Rp {{ number_format($pkg->selling_price_total, 0, ',', '.') }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            / malam
                                        </div>
                                    </div>
                                </div>

                                @php
                                    $from = $pkg->valid_from ? $pkg->valid_from->format('d-m-Y') : null;
                                    $until = $pkg->valid_until ? $pkg->valid_until->format('d-m-Y') : null;
                                @endphp

                                <div class="mt-2 text-xs text-gray-500">
                                    @if ($from || $until)
                                        Berlaku:
                                        {{ $from ?? 'hingga' }}
                                        @if ($until)
                                            &ndash; {{ $until }}
                                        @endif
                                    @else
                                        Tanpa batasan tanggal khusus
                                    @endif
                                </div>

                                {{-- Tombol pilih paket ini --}}
                                <div class="mt-3">
                                    <a href="{{ route('booking.form', [
                                            'room_type_id' => $roomType->id,
                                            'package_id'   => $pkg->id,
                                            'check_in'     => request('check_in'),
                                            'check_out'    => request('check_out'),
                                        ]) }}"
                                        class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                                        Pilih paket ini
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500 italic">
                        Belum ada paket harga aktif untuk kamar ini.
                    </p>
                @endif
            </div>
        </div>
    </div>
@endsection
