@extends('layouts.app')

@section('title', 'Rooms')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800 mb-4">
        Rooms
    </h1>

    <p class="text-gray-600 mb-6">
        Temukan tipe kamar yang tersedia di hotel kami.
    </p>

    @if ($roomTypes->isEmpty())
        <div class="bg-white border border-gray-200 rounded-lg p-4 text-gray-600">
            Belum ada tipe kamar yang aktif.
        </div>
    @else
        <div class="space-y-4">
            @foreach ($roomTypes as $roomType)
                @php
                    // Paket termurah
                    $cheapestPackage = $roomType->packages->sortBy('selling_price_total')->first();

                    // Cari thumbnail kamar
                    $thumbUrl = null;
                    if (!empty($roomType->image_url)) {
                        $thumbUrl = $roomType->image_url;
                    } else {
                        foreach ($roomType->galleryCategories as $cat) {
                            $img = $cat->activeItems->firstWhere('type', 'image');
                            if ($img && $img->image_path) {
                                $thumbUrl = asset('storage/' . $img->image_path);
                                break;
                            }
                        }
                    }
                @endphp

                {{-- CARD KAMAR: gambar kiri, info kanan --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden flex flex-col md:flex-row md:items-stretch">
                    
                    {{-- GAMBAR KIRI --}}
                    @if ($thumbUrl)
                        <div class="w-full md:w-56 h-40 md:h-auto overflow-hidden flex-shrink-0">
                            <img src="{{ $thumbUrl }}"
                                 alt="{{ $roomType->name }}"
                                 class="block w-full h-full md:h-full object-cover">
                        </div>
                    @else
                        <div class="w-full md:w-56 h-40 md:h-auto bg-gray-200 flex items-center justify-center text-xs text-gray-500 flex-shrink-0">
                            No Image
                        </div>
                    @endif

                    {{-- INFO KANAN --}}
                    <div class="p-4 flex-1 flex flex-col">
                        <h2 class="text-lg font-semibold text-gray-800 mb-2">
                            <a href="{{ route('rooms.show', $roomType->id) }}" class="hover:text-blue-600">
                                {{ $roomType->name }}
                            </a>
                        </h2>

                        <p class="text-sm text-gray-600 mb-3">
                            @if ($roomType->description)
                                {{ \Illuminate\Support\Str::limit($roomType->description, 120) }}
                            @else
                                &nbsp;
                            @endif
                        </p>

                        <div class="text-sm text-gray-700 mb-3 space-y-1">
                            <div><span class="font-medium">Max tamu:</span> {{ $roomType->max_guest }}</div>
                            @if ($roomType->size)
                                <div><span class="font-medium">Luas:</span> {{ $roomType->size }}</div>
                            @endif
                            @if ($roomType->bed_type)
                                <div><span class="font-medium">Tempat tidur:</span> {{ $roomType->bed_type }}</div>
                            @endif
                        </div>

                        <div class="mt-auto">
                            @if ($cheapestPackage)
                                <div class="mb-3">
                                    <span class="text-xs uppercase text-gray-500">Mulai dari</span><br>
                                    <span class="text-xl font-bold text-blue-600">
                                        Rp {{ number_format($cheapestPackage->selling_price_total, 0, ',', '.') }}
                                    </span>
                                    <span class="text-sm text-gray-500">/ malam</span>
                                    @if ($cheapestPackage->includes_breakfast)
                                        <span class="ml-1 text-xs text-green-600 font-semibold">
                                            termasuk sarapan
                                        </span>
                                    @endif
                                </div>
                            @else
                                <div class="mb-3 text-sm text-gray-500 italic">
                                    Harga belum tersedia, silakan hubungi hotel.
                                </div>
                            @endif

                            <div class="flex gap-2">
                                <a href="{{ route('rooms.show', $roomType->id) }}"
                                   class="inline-flex items-center justify-center px-3 py-2 text-sm font-medium rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                                    Detail
                                </a>

                                @if ($cheapestPackage)
                                    <a href="{{ route('booking.form', ['room_type_id' => $roomType->id]) }}"
                                        class="inline-flex items-center justify-center px-3 py-2 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                                        Pesan
                                    </a>

                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
