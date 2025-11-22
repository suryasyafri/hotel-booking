@extends('layouts.app')

@section('title', 'Nearby Spot')

@section('content')
    <div class="space-y-8">
        {{-- HERO --}}
        <section class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900 mb-2">
                Tempat Menarik di Sekitar {{ $hotelName }}
            </h1>
            <p class="text-sm text-slate-600 max-w-2xl mb-2">
                Beberapa lokasi populer yang dapat Anda kunjungi selama menginap.
                Jarak dan waktu tempuh dapat berbeda tergantung kondisi lalu lintas.
            </p>
            <p class="text-xs text-slate-500">
                Klik tombol <span class="font-semibold">“Lihat di Google Maps”</span> untuk membuka lokasi di peta.
            </p>
        </section>

        {{-- GRID SPOT --}}
        <section>
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($spots as $spot)
                    <article class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                        {{-- GAMBAR --}}
                        <div class="aspect-video bg-slate-100">
                            @if (!empty($spot['image']))
                                <img src="{{ asset($spot['image']) }}"
                                     alt="{{ $spot['name'] }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-[11px] text-slate-400">
                                    Foto lokasi
                                </div>
                            @endif
                        </div>

                        {{-- KONTEN --}}
                        <div class="p-4 flex-1 flex flex-col">
                            <div class="flex items-start justify-between gap-2 mb-1.5">
                                <h2 class="text-sm font-semibold text-slate-900">
                                    {{ $spot['name'] }}
                                </h2>

                                @if (!empty($spot['distance']))
                                    <span class="text-[11px] text-slate-500 whitespace-nowrap">
                                        {{ $spot['distance'] }}
                                    </span>
                                @endif
                            </div>

                            @if (!empty($spot['category']))
                                <div class="mb-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-blue-50 text-[10px] font-medium text-blue-700">
                                        {{ $spot['category'] }}
                                    </span>
                                </div>
                            @endif

                            @if (!empty($spot['desc']))
                                <p class="text-[11px] text-slate-600 leading-relaxed flex-1">
                                    {{ $spot['desc'] }}
                                </p>
                            @endif

                            @if (!empty($spot['maps_url']))
                                <div class="mt-3 pt-2 border-t border-slate-200">
                                    <a href="{{ $spot['maps_url'] }}"
                                       target="_blank"
                                       rel="noopener"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-600 text-white text-[11px] font-medium hover:bg-blue-700">
                                        Lihat di Google Maps
                                    </a>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
@endsection
