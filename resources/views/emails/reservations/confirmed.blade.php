@component('mail::message')
# Konfirmasi Reservasi

Terima kasih, {{ $reservation->guest->full_name }}.

Reservasi Anda di **{{ $hotelName }}** telah kami terima.

**Kode Reservasi:** {{ $reservation->reservation_code }}

**Detail Menginap:**

- Kamar: {{ $reservation->roomType->name }}
- Paket: {{ $reservation->package_name_snapshot ?? optional($reservation->package)->name }}
- Tanggal: {{ $reservation->check_in_date->format('d-m-Y') }} s/d {{ $reservation->check_out_date->format('d-m-Y') }} ({{ $reservation->nights }} malam)
- Tamu dewasa: {{ $reservation->adult_count }}, Anak-anak: {{ $reservation->child_count }}

@if ($reservation->roomType->allow_bed_preference)
- Preferensi tempat tidur:
    @switch($reservation->bed_preference)
        @case('single_or_double')
            1 Double / Single Bed
            @break
        @case('twin')
            2 Twin Bed
            @break
        @default
            Tidak ada preferensi
    @endswitch
@endif

---

**Ringkasan Harga (nett):**

- Harga per malam: Rp {{ number_format($reservation->final_price_per_night, 0, ',', '.') }}
- Total bayar: Rp {{ number_format($reservation->final_price, 0, ',', '.') }}

---

Silakan unduh lampiran PDF di email ini sebagai bukti reservasi Anda.
Harap tunjukkan bukti ini saat check-in.

@if ($hotelPhone)
Jika ada pertanyaan, hubungi kami di {{ $hotelPhone }}.
@endif

Salam,<br>
{{ $hotelName }}

@endcomponent
