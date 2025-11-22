<!DOCTYPE html>
<html>
<head>
    <title>Checkout Reservasi</title>
</head>
<body>
    <h1>Checkout Reservasi</h1>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $taxPercent = \App\Models\HotelSetting::get('tax_percent', 0);
        $servicePercent = \App\Models\HotelSetting::get('service_charge_percent', 0);
    @endphp


    <h2>Ringkasan Booking</h2>
    <p>
        Kamar: <strong>{{ $roomType->name }}</strong><br>
        Paket: <strong>{{ $package->name }}</strong><br>
        Tanggal: {{ $checkIn->format('d-m-Y') }} s/d {{ $checkOut->format('d-m-Y') }}
        ({{ $nights }} malam)<br>
        Jumlah tamu: {{ $guests }}<br>
        Harga per malam (nett): Rp {{ number_format($package->selling_price_total, 0, ',', '.') }}<br>
        Perkiraan total (nett): Rp {{ number_format($package->selling_price_total * $nights, 0, ',', '.') }}<br>
    </p>

    <p style="font-size: 0.9em; color:#555;">
        *Harga sudah termasuk PPN {{ $taxPercent }}% dan service charge {{ $servicePercent }}%.
    </p>

    <hr>


    <form action="{{ route('booking.processCheckout') }}" method="POST">
        @csrf

        <input type="hidden" name="package_id" value="{{ $package->id }}">
        <input type="hidden" name="check_in" value="{{ $checkIn->toDateString() }}">
        <input type="hidden" name="check_out" value="{{ $checkOut->toDateString() }}">
        <input type="hidden" name="guests" value="{{ $guests }}">

        <h3>Data Tamu</h3>

        <label>Nama lengkap:</label><br>
        <input type="text" name="full_name" value="{{ old('full_name') }}" required><br><br>

        <label>Nomor HP:</label><br>
        <input type="text" name="phone" value="{{ old('phone') }}"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email') }}" required><br><br>

        <label>Perkiraan jam kedatangan:</label><br>
        <input type="text" name="arrival_time" value="{{ old('arrival_time', '14:00-16:00') }}"><br><br>

        @if ($roomType->allow_bed_preference)
            <label>Preferensi tempat tidur:</label><br>
            <select name="bed_preference">
                <option value="no_preference" {{ old('bed_preference') == 'no_preference' ? 'selected' : '' }}>Tidak ada preferensi</option>
                <option value="single_or_double" {{ old('bed_preference') == 'single_or_double' ? 'selected' : '' }}>1 Double / Single Bed</option>
                <option value="twin" {{ old('bed_preference') == 'twin' ? 'selected' : '' }}>2 Twin Bed</option>
            </select>
            <br><br>
        @endif

        <label>Permintaan khusus (optional):</label><br>
        <textarea name="special_request">{{ old('special_request') }}</textarea><br><br>

        <button type="submit">Konfirmasi Reservasi</button>
    </form>
</body>
</html>
