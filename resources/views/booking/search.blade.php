{{-- resources/views/booking/search.blade.php --}}
@extends('layouts.app')

@section('title', 'Cari Kamar')

@section('content')
    @php
        $today = \Carbon\Carbon::today()->toDateString();
    @endphp

    <div class="max-w-3xl mx-auto mt-4 mb-10">
        <h1 class="text-2xl font-semibold text-slate-900 mb-2">
            Cari Ketersediaan Kamar
        </h1>
        <p class="text-sm text-slate-600 mb-4">
            Pilih tanggal menginap dan jumlah tamu, lalu kami akan menampilkan tipe kamar yang tersedia.
        </p>

        {{-- Flash sukses (misal setelah submit reservasi menggunakan route booking.submit) --}}
        @if (session('success'))
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-800 text-sm px-3 py-2">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error validasi --}}
        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 text-red-700 text-sm px-3 py-2">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-xl px-4 py-5 shadow-sm">
            <form method="GET" action="{{ route('booking.search') }}" class="space-y-4 text-sm">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">
                            Check-in
                        </label>
                        <input type="date"
                               name="check_in"
                               value="{{ old('check_in') }}"
                               min="{{ $today }}"
                               class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/60 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">
                            Check-out
                        </label>
                        <input type="date"
                               name="check_out"
                               value="{{ old('check_out') }}"
                               min="{{ $today }}"
                               class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/60 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">
                            Jumlah tamu
                        </label>
                        <input type="number"
                               name="guests"
                               min="1"
                               value="{{ old('guests', 1) }}"
                               class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/60 focus:border-blue-500">
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <p class="text-[11px] text-slate-500">
                        Harga yang ditampilkan di hasil pencarian adalah harga dasar per malam (sebelum pajak & service).
                    </p>
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                        Lihat kamar tersedia
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
