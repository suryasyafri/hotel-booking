<!DOCTYPE html>
<html>
<head>
    <title>Reservasi Berhasil</title>
</head>
<body>
    <h1>Reservasi Berhasil</h1>

    <p>
        Terima kasih! Reservasi Anda telah kami terima.<br>
        Kode reservasi Anda: <strong>{{ $code }}</strong>
    </p>

    <p>
        Silakan simpan kode ini dan tunjukkan saat check-in.<br>
        (Nanti di sini bisa ditambah link untuk download bukti reservasi & detail lainnya.)
    </p>

    <a href="{{ route('booking.index') }}">Kembali ke halaman booking</a>
</body>
</html>
