<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bukti Reservasi - {{ $reservation->reservation_code }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111;
            margin: 0;
            padding: 18px 24px;
        }
        .header {
            border-bottom: 1px solid #cccccc;
            padding-bottom: 6px;
            margin-bottom: 8px;
        }
        .hotel-logo {
            float: left;
            width: 60px;
            height: 60px;
            margin-right: 10px;
        }
        .hotel-info {
            overflow: hidden;
        }
        .hotel-name {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
        }
        .hotel-contact {
            font-size: 10px;
            margin-top: 3px;
            line-height: 1.3;
        }
        .doc-title {
            text-align: right;
            font-size: 13px;
            font-weight: bold;
        }
        .doc-subtitle {
            text-align: right;
            font-size: 10px;
            color: #555;
        }

        .clearfix::after {
            content: "";
            display: block;
            clear: both;
        }

        .row {
            width: 100%;
            margin-bottom: 8px;
        }
        .col-6 {
            float: left;
            width: 50%;
            padding-right: 8px;
        }
        .col-6-right {
            float: left;
            width: 50%;
            padding-left: 8px;
        }

        .section {
            margin-bottom: 8px;
        }
        .section-title {
            font-weight: bold;
            font-size: 12px;
            margin: 0 0 4px 0;
            padding-bottom: 2px;
            border-bottom: 1px solid #dddddd;
        }

        table.info-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.info-table td {
            padding: 2px 0;
            vertical-align: top;
        }
        table.info-table td.label {
            width: 38%;
            font-weight: bold;
            padding-right: 4px;
        }

        table.price-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }
        table.price-table td {
            padding: 3px 2px;
            font-size: 10px;
        }
        table.price-table tr.separator td {
            padding-top: 4px;
        }
        table.price-table tr.total td {
            border-top: 1px solid #000000;
            padding-top: 4px;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .small {
            font-size: 9px;
        }

        .badge {
            display: inline-block;
            padding: 1px 6px;
            border-radius: 3px;
            font-size: 9px;
            border: 1px solid #999999;
        }
        .badge-status-confirmed {
            border-color: #2f855a;
            color: #2f855a;
        }
        .badge-status-pending {
            border-color: #d69e2e;
            color: #975a16;
        }
        .badge-status-canceled {
            border-color: #c53030;
            color: #c53030;
        }

        .footer-note {
            margin-top: 8px;
            padding-top: 4px;
            border-top: 1px dashed #cccccc;
            font-size: 9px;
            color: #555555;
        }
    </style>
</head>
<body>

    @php
        $guest  = $reservation->guest;
        $room   = $reservation->roomType;
        $pkg    = $reservation->package;

        $checkIn  = $reservation->check_in_date instanceof \Carbon\Carbon
            ? $reservation->check_in_date
            : \Carbon\Carbon::parse($reservation->check_in_date);

        $checkOut = $reservation->check_out_date instanceof \Carbon\Carbon
            ? $reservation->check_out_date
            : \Carbon\Carbon::parse($reservation->check_out_date);

        $nights   = $reservation->nights ?? $checkIn->diffInDays($checkOut);

        $taxPercent      = $taxPercent ?? 0;
        $servicePercent  = $servicePercent ?? 0;

        $subtotal        = $reservation->subtotal ?? 0;
        $discountAmount  = $reservation->discount_amount ?? 0;
        $taxAmount       = $reservation->tax_amount ?? 0;
        $serviceAmount   = $reservation->service_charge_amount ?? 0;
        $finalPrice      = $reservation->final_price ?? 0;

        // badge status
        $status = $reservation->status_reservation ?? 'confirmed';
        $statusBadgeClass = 'badge-status-confirmed';
        if ($status === 'pending')  $statusBadgeClass = 'badge-status-pending';
        if (in_array($status, ['canceled','no_show'])) $statusBadgeClass = 'badge-status-canceled';
    @endphp

    {{-- HEADER --}}
    <div class="header clearfix">
        @if (!empty($logoPath))
            <div class="hotel-logo">
                <img src="{{ $logoPath }}" alt="Logo" style="max-width:60px; max-height:60px;">
            </div>
        @endif

        <div class="hotel-info">
            <p class="hotel-name">{{ $hotelName }}</p>
            <div class="hotel-contact">
                @if (!empty($hotelAddress))
                    {{ $hotelAddress }}<br>
                @endif
                @if (!empty($hotelPhone))
                    Telp: {{ $hotelPhone }}
                @endif
                @if (!empty($hotelEmail))
                    @if (!empty($hotelPhone)) | @endif
                    Email: {{ $hotelEmail }}
                @endif
            </div>
        </div>

        <div style="float:right; text-align:right; margin-top:-40px;">
            <div class="doc-title">Bukti Reservasi</div>
            <div class="doc-subtitle">
                Kode: {{ $reservation->reservation_code }}<br>
                Tanggal cetak: {{ now()->format('d-m-Y H:i') }}
            </div>
        </div>
    </div>

    {{-- BARIS STATUS / KAMAR --}}
    <div class="row clearfix">
        <div class="col-6">
            <div class="section">
                <p class="section-title">Informasi Reservasi</p>
                <table class="info-table">
                    <tr>
                        <td class="label">Status Reservasi</td>
                        <td>
                            <span class="badge {{ $statusBadgeClass }}">
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label">Status Pembayaran</td>
                        <td>{{ ucfirst($reservation->payment_status ?? 'unpaid') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Sumber Booking</td>
                        <td>{{ ucfirst($reservation->booking_source ?? 'website') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Dibuat pada</td>
                        <td>{{ optional($reservation->created_at)->format('d-m-Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="col-6-right">
            <div class="section">
                <p class="section-title">Informasi Kamar</p>
                <table class="info-table">
                    <tr>
                        <td class="label">Tipe Kamar</td>
                        <td>{{ $room->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Paket</td>
                        <td>
                            {{ $reservation->package_name_snapshot ?? ($pkg->name ?? '-') }}
                            @if ($pkg && $pkg->includes_breakfast)
                                (termasuk sarapan)
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="label">Jumlah Tamu</td>
                        <td>
                            {{ $reservation->adult_count ?? 0 }} dewasa
                            @if (($reservation->child_count ?? 0) > 0)
                                , {{ $reservation->child_count }} anak
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="label">Preferensi Bed</td>
                        <td>
                            @php
                                $bedPref = $reservation->bed_preference ?? 'no_preference';
                                $bedText = 'Tidak ada (bebas)';
                                if ($bedPref === 'single_or_double') $bedText = 'Single / Double';
                                if ($bedPref === 'twin') $bedText = 'Twin';
                            @endphp
                            {{ $bedText }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- DUA KOLOM: DATA TAMU & DETAIL MENGINAP --}}
    <div class="row clearfix">
        <div class="col-6">
            <div class="section">
                <p class="section-title">Data Tamu</p>
                <table class="info-table">
                    <tr>
                        <td class="label">Nama Tamu</td>
                        <td>{{ $guest->full_name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Email</td>
                        <td>{{ $guest->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">No. Telepon</td>
                        <td>{{ $guest->phone ?? '-' }}</td>
                    </tr>
                    @if (!empty($guest->id_number))
                        <tr>
                            <td class="label">No. Identitas</td>
                            <td>{{ $guest->id_number }}</td>
                        </tr>
                    @endif
                    @if (!empty($guest->address))
                        <tr>
                            <td class="label">Alamat</td>
                            <td>{{ $guest->address }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>

        <div class="col-6-right">
            <div class="section">
                <p class="section-title">Detail Menginap</p>
                <table class="info-table">
                    <tr>
                        <td class="label">Check-in</td>
                        <td>{{ $checkIn->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Check-out</td>
                        <td>{{ $checkOut->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Lama Menginap</td>
                        <td>{{ $nights }} malam</td>
                    </tr>
                    <tr>
                        <td class="label">Perkiraan Kedatangan</td>
                        <td>{{ $reservation->arrival_time ?? '-' }}</td>
                    </tr>
                    @if (!empty($reservation->special_request))
                        <tr>
                            <td class="label">Catatan Tamu</td>
                            <td>{{ $reservation->special_request }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    {{-- RINCIAN HARGA --}}
    <div class="section">
        <p class="section-title">Rincian Harga</p>

        <table class="price-table">
            <tr>
                <td>Tarif dasar per malam</td>
                <td class="text-right">
                    Rp {{ number_format($reservation->base_price_per_night ?? 0, 0, ',', '.') }}
                </td>
            </tr>
            <tr>
                <td>x {{ $nights }} malam</td>
                <td class="text-right">
                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                </td>
            </tr>

            @if ($discountAmount > 0)
                <tr>
                    <td>Diskon</td>
                    <td class="text-right">
                        - Rp {{ number_format($discountAmount, 0, ',', '.') }}
                    </td>
                </tr>
            @endif

            <tr class="separator">
                <td>Pajak ({{ $taxPercent }}%)</td>
                <td class="text-right">
                    Rp {{ number_format($taxAmount, 0, ',', '.') }}
                </td>
            </tr>
            <tr>
                <td>Service Charge ({{ $servicePercent }}%)</td>
                <td class="text-right">
                    Rp {{ number_format($serviceAmount, 0, ',', '.') }}
                </td>
            </tr>

            <tr class="total">
                <td>Total yang dibayar tamu</td>
                <td class="text-right">
                    Rp {{ number_format($finalPrice, 0, ',', '.') }}
                </td>
            </tr>
        </table>

        <p class="small" style="margin-top:3px;">
            * Nominal di atas merupakan estimasi total sesuai paket yang dipilih.  
            Pembayaran dilakukan di hotel dengan metode:
            {{ $reservation->payment_method === 'pay_at_hotel' ? 'Bayar di hotel' : ($reservation->payment_method ?? '-') }}.
        </p>
    </div>

    {{-- CATATAN KAKI --}}
    <div class="footer-note">
        Dokumen ini adalah bukti reservasi sah yang diterbitkan secara otomatis oleh sistem
        booking {{ $hotelName }}.  
        Harap tunjukkan bukti ini saat check-in. Jika ada perubahan atau pembatalan,
        silakan hubungi hotel melalui kontak di atas.
    </div>

</body>
</html>
