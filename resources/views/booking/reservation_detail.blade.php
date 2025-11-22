@extends('layouts.app')

@section('title', 'Reservasi Berhasil')

@section('content')
    <div class="max-w-4xl mx-auto">
        {{-- Banner sukses --}}
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl p-4 mb-6 flex items-start gap-3">
            <div class="mt-1">
                {{-- ikon centang sederhana --}}
                <div class="w-8 h-8 rounded-full bg-green-600 flex items-center justify-center text-white font-bold">
                    ✓
                </div>
            </div>
            <div>
                <h1 class="text-xl font-semibold mb-1">
                    Terima kasih, reservasi Anda sudah kami terima.
                </h1>
                <p class="text-sm">
                    Simpan kode reservasi ini sebagai bukti saat check-in:
                    <span class="font-mono font-semibold bg-white/70 border border-green-200 rounded px-2 py-0.5">
                        {{ $reservation->reservation_code }}
                    </span>
                </p>
            </div>
        </div>

        {{-- Grid utama: info reservasi + tombol aksi --}}
        <div class="grid gap-6 md:grid-cols-3">
            {{-- Kolom kiri: info hotel & tindakan --}}
            <div class="md:col-span-1 space-y-4">
                {{-- Info hotel singkat (kalau mau diisi dari HotelSetting nanti) --}}
                <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
                    <h2 class="text-sm font-semibold text-gray-700 mb-2 uppercase">
                        Informasi Hotel
                    </h2>
                    <div class="text-sm text-gray-700 space-y-1">
                        <div class="font-semibold">
                            {{ \App\Models\HotelSetting::get('hotel_name', 'Hotel') }}
                        </div>
                        @php
                            $hotelAddress = \App\Models\HotelSetting::get('hotel_address', null);
                            $hotelPhone   = \App\Models\HotelSetting::get('hotel_phone', null);
                            $hotelEmail   = \App\Models\HotelSetting::get('hotel_email_reservation', null);
                        @endphp

                        @if ($hotelAddress)
                            <div>{{ $hotelAddress }}</div>
                        @endif
                        @if ($hotelPhone)
                            <div>Telp: {{ $hotelPhone }}</div>
                        @endif
                        @if ($hotelEmail)
                            <div>Email: {{ $hotelEmail }}</div>
                        @endif
                    </div>
                </div>

                {{-- Box status & aksi --}}
                <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm space-y-3">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-700 mb-1 uppercase">
                            Status Reservasi
                        </h2>

                        @php
                            $status = $reservation->status_reservation ?? 'confirmed';
                            $paymentStatus = $reservation->payment_status ?? 'unpaid';
                        @endphp

                        <div class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                            @if ($status === 'confirmed')
                                bg-green-100 text-green-800
                            @elseif ($status === 'pending')
                                bg-yellow-100 text-yellow-800
                            @else
                                bg-gray-100 text-gray-700
                            @endif
                        ">
                            @if ($status === 'confirmed')
                                Terkonfirmasi
                            @elseif ($status === 'pending')
                                Menunggu Konfirmasi
                            @else
                                {{ ucfirst($status) }}
                            @endif
                        </div>
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold text-gray-700 mb-1 uppercase">
                            Status Pembayaran
                        </h2>
                        <div class="text-sm">
                            @if ($paymentStatus === 'unpaid')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                    Belum dibayar
                                </span>
                                <p class="mt-1 text-xs text-gray-600">
                                    Metode pembayaran: 
                                    <span class="font-medium">
                                        {{ $reservation->payment_method === 'pay_at_hotel' ? 'Bayar di hotel' : ucfirst($reservation->payment_method ?? '-') }}
                                    </span>
                                </p>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Sudah dibayar
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Tombol aksi --}}
                    <div class="pt-2 border-t border-gray-200 space-y-2 print:hidden">
                        <a href="{{ route('reservation.pdf', ['code' => $reservation->reservation_code]) }}"
                           class="w-full inline-flex justify-center items-center px-3 py-2 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                            Download Bukti Reservasi (PDF)
                        </a>

                        <button type="button"
                                onclick="window.print()"
                                class="w-full inline-flex justify-center items-center px-3 py-2 text-sm font-medium rounded-lg border border-gray-300 text-gray-700 bg-white hover:bg-gray-50">
                            Cetak Halaman Ini
                        </button>

                        <a href="{{ route('booking.index') }}"
                           class="w-full inline-flex justify-center items-center px-3 py-2 text-sm font-medium rounded-lg border border-gray-200 text-gray-700 bg-white hover:bg-gray-50">
                            Kembali ke Pencarian Kamar
                        </a>
                    </div>
                </div>
            </div>

            {{-- Kolom kanan: detail reservasi --}}
            <div class="md:col-span-2 space-y-4">
                {{-- Detail tamu --}}
                <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
                    <h2 class="text-sm font-semibold text-gray-700 mb-3 uppercase">
                        Detail Tamu
                    </h2>
                    <div class="grid md:grid-cols-2 gap-3 text-sm text-gray-800">
                        <div>
                            <div class="text-gray-500 text-xs uppercase">Nama tamu utama</div>
                            <div class="font-medium">
                                {{ $reservation->guest->full_name ?? '-' }}
                            </div>
                        </div>
                        <div>
                            <div class="text-gray-500 text-xs uppercase">Email</div>
                            <div>{{ $reservation->guest->email ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="text-gray-500 text-xs uppercase">No. Handphone</div>
                            <div>{{ $reservation->guest->phone ?? '-' }}</div>
                        </div>
                        @if ($reservation->arrival_time)
                            <div>
                                <div class="text-gray-500 text-xs uppercase">Perkiraan waktu kedatangan</div>
                                <div>{{ $reservation->arrival_time }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Detail menginap --}}
                <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
                    <h2 class="text-sm font-semibold text-gray-700 mb-3 uppercase">
                        Detail Menginap
                    </h2>

                    <div class="grid md:grid-cols-2 gap-3 text-sm text-gray-800 mb-4">
                        <div>
                            <div class="text-gray-500 text-xs uppercase">Check-in</div>
                            <div class="font-medium">
                                {{ optional($reservation->check_in_date)->format('d M Y') }}
                            </div>
                        </div>
                        <div>
                            <div class="text-gray-500 text-xs uppercase">Check-out</div>
                            <div class="font-medium">
                                {{ optional($reservation->check_out_date)->format('d M Y') }}
                            </div>
                        </div>
                        <div>
                            <div class="text-gray-500 text-xs uppercase">Jumlah malam</div>
                            <div>{{ $reservation->nights }} malam</div>
                        </div>
                        <div>
                            <div class="text-gray-500 text-xs uppercase">Jumlah kamar</div>
                            <div>{{ $reservation->room_quantity ?? 1 }} kamar</div>
                        </div>
                        <div>
                            <div class="text-gray-500 text-xs uppercase">Jumlah tamu</div>
                            <div>
                                {{ $reservation->adult_count }} dewasa
                                @if ($reservation->child_count)
                                    , {{ $reservation->child_count }} anak
                                @endif
                            </div>
                        </div>
                        <div>
                            <div class="text-gray-500 text-xs uppercase">Preferensi tempat tidur</div>
                            <div>
                                @php
                                    $bedPref = $reservation->bed_preference ?? 'no_preference';
                                    $bedLabel = match ($bedPref) {
                                        'no_preference'      => 'Tidak ada (bebas)',
                                        'single_or_double'   => 'Single / Double',
                                        'twin'               => 'Twin bed',
                                        default              => ucfirst(str_replace('_', ' ', $bedPref)),
                                    };
                                @endphp
                                {{ $bedLabel }}
                            </div>
                        </div>
                    </div>

                    {{-- Info kamar & paket --}}
                    <div class="border-t border-gray-200 pt-3 mt-2">
                        <div class="text-gray-500 text-xs uppercase mb-2">
                            Kamar & Paket
                        </div>
                        <div class="space-y-1 text-sm text-gray-800">
                            <div class="font-semibold">
                                {{ $reservation->roomType->name ?? '-' }}
                            </div>
                            <div>
                                Paket:
                                <span class="font-medium">
                                    {{ $reservation->package_name_snapshot ?? ($reservation->package->name ?? '-') }}
                                </span>
                                @if (($reservation->package->includes_breakfast ?? false) === true)
                                    <span class="ml-1 text-xs text-green-600 font-semibold">
                                        (termasuk sarapan)
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Catatan khusus --}}
                    @if ($reservation->special_request)
                        <div class="border-t border-gray-200 pt-3 mt-3">
                            <div class="text-gray-500 text-xs uppercase mb-1">
                                Catatan khusus
                            </div>
                            <p class="text-sm text-gray-800 whitespace-pre-line">
                                {{ $reservation->special_request }}
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Ringkasan harga --}}
                <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
                    <h2 class="text-sm font-semibold text-gray-700 mb-3 uppercase">
                        Ringkasan Harga
                    </h2>

                    @php
                        $perNightFinal  = $reservation->final_price_per_night ?? 0;
                        $roomQty        = $reservation->room_quantity ?? 1;
                        $nights         = $reservation->nights ?? 1;
                        $subtotal       = $reservation->subtotal ?? 0;
                        $taxAmount      = $reservation->tax_amount ?? 0;
                        $serviceAmount  = $reservation->service_charge_amount ?? 0;
                        $discount       = $reservation->discount_amount ?? 0;
                        $finalPrice     = $reservation->final_price ?? 0;

                        $taxPercent     = (float) \App\Models\HotelSetting::get('tax_percent', 0);
                        $servicePercent = (float) \App\Models\HotelSetting::get('service_charge_percent', 0);
                    @endphp

                    <div class="text-sm text-gray-800 space-y-1">
                        <div class="flex justify-between">
                            <span>
                                {{ $roomQty }} kamar × {{ $nights }} malam
                            </span>
                            <span>
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        @if ($discount > 0)
                            <div class="flex justify-between text-green-700">
                                <span>Diskon</span>
                                <span>- Rp {{ number_format($discount, 0, ',', '.') }}</span>
                            </div>
                        @endif

                        @if ($taxAmount > 0)
                            <div class="flex justify-between text-gray-700">
                                <span>Pajak ({{ rtrim(rtrim(number_format($taxPercent, 2, ',', ''), '0'), ',') }}%)</span>
                                <span>Rp {{ number_format($taxAmount, 0, ',', '.') }}</span>
                            </div>
                        @endif

                        @if ($serviceAmount > 0)
                            <div class="flex justify-between text-gray-700">
                                <span>Service ({{ rtrim(rtrim(number_format($servicePercent, 2, ',', ''), '0'), ',') }}%)</span>
                                <span>Rp {{ number_format($serviceAmount, 0, ',', '.') }}</span>
                            </div>
                        @endif

                        <div class="border-t border-gray-200 mt-2 pt-2 flex justify-between items-center">
                            <span class="font-semibold text-gray-900">
                                Total yang dibayarkan tamu
                            </span>
                            <span class="text-lg font-bold text-blue-600">
                                Rp {{ number_format($finalPrice, 0, ',', '.') }}
                            </span>
                        </div>

                        <p class="mt-2 text-xs text-gray-500">
                            Pembayaran dilakukan di hotel saat check-in, kecuali terdapat kesepakatan lain dengan pihak hotel.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
