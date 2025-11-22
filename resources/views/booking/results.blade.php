{{-- resources/views/booking/results.blade.php --}}
@extends('layouts.app')

@section('title', 'Hasil Pencarian Kamar')

@section('content')
    @php
        use Carbon\Carbon;

        // $checkIn dan $checkOut dikirim dari controller sebagai Carbon instance
        $checkInDate  = $checkIn instanceof Carbon ? $checkIn : Carbon::parse($checkIn);
        $checkOutDate = $checkOut instanceof Carbon ? $checkOut : Carbon::parse($checkOut);

        $checkInStr  = $checkInDate->format('Y-m-d');
        $checkOutStr = $checkOutDate->format('Y-m-d');

        $checkInHuman  = $checkInDate->format('d-m-Y');
        $checkOutHuman = $checkOutDate->format('d-m-Y');
    @endphp

    <div class="max-w-6xl mx-auto mt-4 mb-10">
        {{-- Header + ringkasan pencarian --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">
                    Kamar Tersedia
                </h1>
                <p class="text-sm text-slate-600 mt-1">
                    Menginap dari <span class="font-medium">{{ $checkInHuman }}</span>
                    sampai <span class="font-medium">{{ $checkOutHuman }}</span>
                    ({{ $nights }} malam) &middot;
                    {{ $guests }} tamu
                </p>
            </div>

            {{-- Form untuk ganti tanggal cepat --}}
            <div class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs">
                <form method="GET" action="{{ route('booking.search') }}" class="flex flex-wrap items-center gap-2">
                    <div>
                        <label class="block text-[10px] text-slate-500 mb-0.5">Check-in</label>
                        <input type="date"
                               name="check_in"
                               value="{{ $checkInStr }}"
                               class="rounded-md border border-slate-300 px-2 py-1 text-xs focus:outline-none focus:ring focus:ring-blue-200">
                    </div>
                    <div>
                        <label class="block text-[10px] text-slate-500 mb-0.5">Check-out</label>
                        <input type="date"
                               name="check_out"
                               value="{{ $checkOutStr }}"
                               class="rounded-md border border-slate-300 px-2 py-1 text-xs focus:outline-none focus:ring focus:ring-blue-200">
                    </div>
                    <div>
                        <label class="block text-[10px] text-slate-500 mb-0.5">Tamu</label>
                        <input type="number"
                               name="guests"
                               min="1"
                               value="{{ $guests }}"
                               class="w-16 rounded-md border border-slate-300 px-2 py-1 text-xs focus:outline-none focus:ring focus:ring-blue-200">
                    </div>
                    <div class="pt-4">
                        <button type="submit"
                                class="inline-flex items-center px-3 py-1.5 rounded-md bg-blue-600 text-white text-xs font-medium hover:bg-blue-700">
                            Ubah tanggal
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Kalau tidak ada kamar tersedia --}}
        @if (empty($availableRoomTypes) || count($availableRoomTypes) === 0)
            <div class="bg-white border border-slate-200 rounded-xl px-4 py-5 text-sm text-slate-700">
                <p class="font-semibold text-slate-900 mb-1">
                    Tidak ada kamar yang tersedia untuk tanggal tersebut.
                </p>
                <p class="text-sm text-slate-600 mb-2">
                    Silakan coba:
                </p>
                <ul class="list-disc list-inside text-sm text-slate-600 space-y-1">
                    <li>Ganti tanggal menginap.</li>
                    <li>Mengurangi jumlah kamar (nanti setelah kita aktifkan group booking).</li>
                    <li>Menghubungi resepsionis hotel secara langsung.</li>
                </ul>

                <div class="mt-3 flex gap-2">
                    <a href="{{ route('booking.index') }}"
                       class="inline-flex items-center px-4 py-2 rounded-md border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">
                        &larr; Kembali ke form pencarian
                    </a>
                </div>
            </div>
        @else
            {{-- List tipe kamar tersedia --}}
            <div class="space-y-4">
                @foreach ($availableRoomTypes as $item)
                    @php
                        /** @var \App\Models\RoomType $roomType */
                        $roomType = $item['room_type'];
                        $packages = $item['packages'];

                        // Pilih paket termurah untuk ditonjolkan
                        $cheapest = $packages->sortBy('selling_price_total')->first();
                    @endphp

                    <div class="bg-white border border-slate-200 rounded-xl px-4 py-4 md:px-5 md:py-5 flex flex-col gap-3 md:flex-row md:items-stretch">
                        {{-- Gambar kamar (kalau ada) --}}
                        @php
                            $thumb = null;
                            if ($roomType->galleryItems && $roomType->galleryItems->count()) {
                                $firstImage = $roomType->galleryItems->first(function ($gi) {
                                    return $gi->isImage() && $gi->image_path;
                                });
                                if ($firstImage) {
                                    $thumb = asset('storage/' . $firstImage->image_path);
                                }
                            }
                        @endphp

                        <div class="w-full md:w-1/3 lg:w-1/4">
                            @if ($thumb)
                                <div class="h-40 md:h-full max-h-52 overflow-hidden rounded-lg bg-slate-100">
                                    <img src="{{ $thumb }}"
                                         alt="{{ $roomType->name }}"
                                         class="w-full h-full object-cover">
                                </div>
                            @else
                                <div class="h-40 md:h-full max-h-52 rounded-lg bg-slate-100 flex items-center justify-center text-xs text-slate-400">
                                    Tidak ada foto
                                </div>
                            @endif
                        </div>

                        {{-- Info kamar + paket --}}
                        <div class="flex-1 flex flex-col md:flex-row gap-3">
                            {{-- Info kamar --}}
                            <div class="flex-1">
                                <h2 class="text-base md:text-lg font-semibold text-slate-900 mb-1">
                                    {{ $roomType->name }}
                                </h2>
                                <p class="text-[11px] text-slate-500 mb-2">
                                    Max {{ $roomType->max_guest }} tamu
                                    @if ($roomType->bed_type)
                                        &middot; {{ $roomType->bed_type }}
                                    @endif
                                    @if ($roomType->size)
                                        &middot; {{ $roomType->size }}
                                    @endif
                                </p>

                                <p class="text-xs text-slate-600 mb-2 line-clamp-3">
                                    {{ $roomType->description ?? 'Kamar nyaman dengan fasilitas standar hotel.' }}
                                </p>

                                <div class="flex flex-wrap gap-2 mt-1">
                                    <a href="{{ route('rooms.show', $roomType->id) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-md border border-slate-300 bg-white text-[11px] font-medium text-slate-700 hover:bg-slate-50">
                                        Lihat detail kamar
                                    </a>
                                    <a href="{{ route('gallery.index') }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-md border border-slate-200 bg-slate-50 text-[11px] font-medium text-slate-700 hover:bg-slate-100">
                                        Lihat galeri hotel
                                    </a>
                                </div>
                            </div>

                            {{-- Paket harga untuk tipe kamar ini --}}
                            <div class="w-full md:w-2/5">
                                <div class="border border-slate-200 rounded-lg p-3 text-xs text-slate-700 bg-slate-50/60">
                                    <p class="text-[11px] font-semibold text-slate-800 mb-2">
                                        Pilih Paket Harga
                                    </p>

                                    @foreach ($packages as $pkg)
                                        @php
                                            /** @var \App\Models\RoomTypePackage $pkg */
                                            $pkgLabel = $pkg->name;
                                            $nett     = $pkg->selling_price_total;
                                            $promo    = $pkg->promo_label;
                                        @endphp
                                        <div class="border border-slate-200 bg-white rounded-md px-3 py-2 mb-2">
                                            <div class="flex items-center justify-between gap-2">
                                                <div>
                                                    <p class="font-semibold text-[13px] text-slate-900">
                                                        {{ $pkgLabel }}
                                                    </p>
                                                    <p class="text-[11px] text-slate-500">
                                                        Rp {{ number_format($nett, 0, ',', '.') }} / malam
                                                        @if ($pkg->includes_breakfast)
                                                            <span class="ml-1 text-[10px] text-emerald-600 font-semibold">
                                                                termasuk sarapan
                                                            </span>
                                                        @endif
                                                    </p>
                                                    @if ($promo)
                                                        <p class="text-[10px] text-orange-600 mt-0.5">
                                                            {{ $promo }}
                                                        </p>
                                                    @endif
                                                </div>
                                                <div class="flex flex-col items-end gap-1">
                                                    <a href="{{ route('booking.form', [
                                                        'room_type_id' => $roomType->id,
                                                        'package_id'   => $pkg->id,
                                                        'check_in'     => $checkInStr,
                                                        'check_out'    => $checkOutStr,
                                                    ]) }}"
                                                       class="inline-flex items-center px-3 py-1.5 rounded-md bg-blue-600 text-white text-[11px] font-medium hover:bg-blue-700 whitespace-nowrap">
                                                        Pilih paket
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                    @if ($packages->isEmpty())
                                        <p class="text-[11px] text-red-500">
                                            Belum ada paket harga aktif untuk kamar ini.
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mt-5">
            <a href="{{ route('booking.index') }}"
               class="inline-flex items-center px-4 py-2 rounded-md border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">
                &larr; Kembali ke form pencarian
            </a>
        </div>
    </div>
@endsection
