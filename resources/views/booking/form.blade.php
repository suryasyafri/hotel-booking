@extends('layouts.app')

@section('title', 'Booking Kamar')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800 mb-4">
        Booking Kamar
    </h1>

    @if (! $roomType)
        <div class="bg-white border border-red-200 text-red-700 rounded-lg p-4 text-sm">
            Tipe kamar tidak ditemukan. Silakan kembali ke
            <a href="{{ route('rooms.index') }}" class="underline font-medium">daftar kamar</a>.
        </div>
        @php return; @endphp
    @endif

    @php
        // Pastikan nilai untuk input type="date" dalam format YYYY-MM-DD (atau kosong)
        $checkInValue  = old('check_in',  $checkIn  ?: '');
        $checkOutValue = old('check_out', $checkOut ?: '');
    @endphp

    <div class="grid gap-6 md:grid-cols-3">
        {{-- RINGKASAN KAMAR & PAKET --}}
        <div class="md:col-span-1 space-y-4">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <h2 class="text-lg font-semibold text-gray-800 mb-2">
                    {{ $roomType->name }}
                </h2>

                <div class="text-sm text-gray-700 mb-2">
                    <div><span class="font-medium">Max tamu:</span> {{ $roomType->max_guest }}</div>
                    @if ($roomType->size)
                        <div><span class="font-medium">Luas:</span> {{ $roomType->size }}</div>
                    @endif
                    @if ($roomType->bed_type)
                        <div><span class="font-medium">Tempat tidur:</span> {{ $roomType->bed_type }}</div>
                    @endif
                </div>

                @if ($selectedPackage)
                    <div class="mt-3 border-t border-gray-200 pt-3">
                        <div class="text-xs text-gray-500 uppercase mb-1">
                            Paket yang dipilih
                        </div>
                        <div class="font-semibold text-gray-800">
                            {{ $selectedPackage->name }}
                        </div>
                        <div class="text-sm text-gray-600">
                            Rp {{ number_format($selectedPackage->selling_price_total, 0, ',', '.') }} / malam
                            @if ($selectedPackage->includes_breakfast)
                                <span class="ml-1 text-xs text-green-600 font-semibold">
                                    termasuk sarapan
                                </span>
                            @endif
                        </div>
                    </div>
                @else
                    <p class="mt-2 text-xs text-red-500">
                        Paket harga belum dipilih / tidak tersedia.
                    </p>
                @endif
            </div>

            {{-- RINGKASAN HARGA (AUTO UPDATE) --}}
            @php
                $perNight = $selectedPackage ? $selectedPackage->selling_price_total : 0;
            @endphp

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4"
                 id="summary_box"
                 data-per-night="{{ $perNight }}">
                <h2 class="text-lg font-semibold text-gray-800 mb-2">
                    Ringkasan Harga
                </h2>

                <div class="text-sm text-gray-700 space-y-1">
                    <div>
                        <span class="font-medium">Check-in:</span>
                        <span id="summary_checkin_text">{{ $checkIn ?: '-' }}</span>
                    </div>
                    <div>
                        <span class="font-medium">Check-out:</span>
                        <span id="summary_checkout_text">{{ $checkOut ?: '-' }}</span>
                    </div>

                    <div>
                        <span class="font-medium">Malam:</span>
                        <span id="summary_nights_text">{{ $nights ?: '-' }}</span>
                    </div>

                    <div id="summary_total_wrapper" class="{{ ($selectedPackage && $nights) ? 'border-t border-gray-200 pt-2 mt-2' : 'mt-2' }}">
                        @if ($selectedPackage && $nights)
                            <div class="text-xs text-gray-500 uppercase mb-1">
                                Total estimasi
                            </div>
                            <div class="text-xl font-bold text-blue-600" id="summary_total_text">
                                Rp {{ number_format($totalPrice, 0, ',', '.') }}
                            </div>
                            <div class="text-xs text-gray-500" id="summary_hint_text">
                                Estimasi total, harga final akan dikonfirmasi saat kedatangan.
                            </div>
                        @else
                            <div class="text-xs text-gray-500" id="summary_hint_text">
                                Isi tanggal menginap untuk melihat estimasi total.
                            </div>
                            <div class="text-xl font-bold text-blue-600 hidden" id="summary_total_text"></div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        {{-- FORM BOOKING --}}
        <div class="md:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h2 class="text-lg font-semibold text-gray-800 mb-3">
                    Data Reservasi
                </h2>

                {{-- Tampilkan error validasi kalau ada --}}
                @if ($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg p-3">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('booking.submit') }}">
                    @csrf

                    {{-- Hidden: package_id (processCheckout pakai ini) --}}
                    @if ($selectedPackage)
                        <input type="hidden" name="package_id" value="{{ $selectedPackage->id }}">
                    @endif

                    <div class="grid gap-4 md:grid-cols-2">
                        {{-- Tanggal check-in / check-out --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Check-in
                            </label>
                            <input type="date"
                                name="check_in"
                                value="{{ $checkInValue }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Check-out
                            </label>
                            <input type="date"
                                name="check_out"
                                value="{{ $checkOutValue }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        {{-- Nama tamu (full_name) --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Nama lengkap
                            </label>
                            <input type="text"
                                name="full_name"
                                value="{{ old('full_name') }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                required>
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Email
                            </label>
                            <input type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                required>
                        </div>

                        {{-- No. HP (phone) --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                No. handphone
                            </label>
                            <input type="text"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        {{-- Jumlah kamar --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Jumlah kamar
                            </label>
                            <input type="number"
                                name="room_quantity"
                                min="1"
                                value="{{ old('room_quantity', 1) }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                required>
                        </div>

                        {{-- Jumlah tamu (guests) --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Jumlah tamu
                            </label>
                            <input type="number"
                                name="guests"
                                min="1"
                                value="{{ old('guests', 1) }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                required>
                        </div>

                        {{-- Perkiraan waktu kedatangan (arrival_time) --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Perkiraan waktu kedatangan (opsional)
                            </label>
                            <input type="text"
                                name="arrival_time"
                                value="{{ old('arrival_time') }}"
                                placeholder="Misal: sekitar jam 14:00 atau setelah jam 9 malam"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        {{-- Bed preference jika diizinkan --}}
                        @if ($roomType->allow_bed_preference)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Preferensi tempat tidur
                                </label>
                                <select name="bed_preference"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Tidak ada (bebas)</option>
                                    <option value="single_or_double" @selected(old('bed_preference') === 'single_or_double')>
                                        Single / Double
                                    </option>
                                    <option value="twin" @selected(old('bed_preference') === 'twin')>
                                        Twin
                                    </option>
                                </select>
                            </div>
                        @endif
                    </div>

                    {{-- Catatan --}}
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Catatan khusus (opsional)
                        </label>
                        <textarea name="special_request"
                                rows="3"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Misal: datang larut malam, minta lantai non-smoking, dll.">{{ old('special_request') }}</textarea>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center px-5 py-2.5 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                            Konfirmasi Reservasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkInInput  = document.querySelector('input[name="check_in"]');
    const checkOutInput = document.querySelector('input[name="check_out"]');

    const summaryBox      = document.getElementById('summary_box');
    const perNight        = parseFloat(summaryBox?.dataset.perNight || '0');

    const checkinTextEl   = document.getElementById('summary_checkin_text');
    const checkoutTextEl  = document.getElementById('summary_checkout_text');
    const nightsTextEl    = document.getElementById('summary_nights_text');
    const totalTextEl     = document.getElementById('summary_total_text');
    const hintTextEl      = document.getElementById('summary_hint_text');
    const totalWrapperEl  = document.getElementById('summary_total_wrapper');

    const roomQtyInput    = document.querySelector('input[name="room_quantity"]');

    function getRoomQty() {
        if (!roomQtyInput) return 1;
        const val = parseInt(roomQtyInput.value || '1', 10);
        if (isNaN(val) || val < 1) return 1;
        return val;
    }


    function formatRupiah(angka) {
        if (!angka || isNaN(angka)) return '-';
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function recalcSummary() {
        if (!checkInInput || !checkOutInput || !summaryBox) return;

        const ci = checkInInput.value;
        const co = checkOutInput.value;

        // update teks tanggal
        checkinTextEl.textContent  = ci || '-';
        checkoutTextEl.textContent = co || '-';

        if (!ci || !co || !perNight) {
            nightsTextEl.textContent = '-';
            totalTextEl.textContent  = '';
            totalTextEl.classList.add('hidden');
            totalWrapperEl.classList.remove('border-t', 'border-gray-200', 'pt-2', 'mt-2');
            hintTextEl.textContent   = 'Isi tanggal menginap untuk melihat estimasi total.';
            return;
        }

        const ciDate = new Date(ci);
        const coDate = new Date(co);

        if (isNaN(ciDate.getTime()) || isNaN(coDate.getTime()) || coDate <= ciDate) {
            nightsTextEl.textContent = '-';
            totalTextEl.textContent  = '';
            totalTextEl.classList.add('hidden');
            totalWrapperEl.classList.remove('border-t', 'border-gray-200', 'pt-2', 'mt-2');
            hintTextEl.textContent   = 'Tanggal check-out harus setelah tanggal check-in.';
            return;
        }

        const diffMs   = coDate - ciDate;
        const nights   = Math.max(1, diffMs / (1000 * 60 * 60 * 24));
        const roomQty  = getRoomQty();
        const total    = nights * perNight * roomQty;

        nightsTextEl.textContent = nights.toString();

        totalWrapperEl.classList.add('border-t', 'border-gray-200', 'pt-2', 'mt-2');
        totalTextEl.classList.remove('hidden');
        totalTextEl.textContent = formatRupiah(total);

        hintTextEl.textContent = 'Estimasi total, harga final akan dikonfirmasi saat kedatangan.';
    }

    if (checkInInput)  checkInInput.addEventListener('change', recalcSummary);
    if (checkOutInput) checkOutInput.addEventListener('change', recalcSummary);
    if (roomQtyInput)  roomQtyInput.addEventListener('change', recalcSummary);

    // Hitung sekali di awal (kalau ada nilai dari URL)
    recalcSummary();
});
</script>
@endpush
