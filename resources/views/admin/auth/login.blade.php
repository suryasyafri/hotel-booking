{{-- resources/views/admin/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login Admin - Hotel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Tailwind sementara via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Jika Vite kamu jalan, ini ikut ter-load. Kalau belum, tidak apa-apa. --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center">

    <div class="absolute top-4 left-4">
        <a href="{{ url('/') }}"
           class="inline-flex items-center gap-1 text-xs font-medium text-slate-600 hover:text-slate-900">
            <span class="text-lg">&larr;</span>
            <span>Kembali ke website</span>
        </a>
    </div>

    <div class="w-full max-w-5xl mx-4 bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col md:flex-row">

        {{-- Panel kiri: brand hotel --}}
        <div class="hidden md:flex md:flex-col md:w-1/2 bg-slate-900 text-slate-100 p-8 justify-between">
            <div>
                <div class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-3">
                    Hotel Management
                </div>
                <h1 class="text-2xl font-semibold mb-2">
                    Panel Admin Hotel
                </h1>
                <p class="text-sm text-slate-300">
                    Kelola reservasi, frontdesk, allotment, paket kamar, dan galeri hotel dalam satu tempat.
                </p>
            </div>

            <div class="mt-8 text-xs text-slate-400">
                <p class="font-semibold text-slate-300 mb-1">Tips keamanan:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    <li>Jangan bagikan akun admin ke orang lain.</li>
                    <li>Logout setelah selesai menggunakan panel admin.</li>
                    <li>Gunakan password yang kuat dan unik.</li>
                </ul>
            </div>
        </div>

        {{-- Panel kanan: form login --}}
        <div class="w-full md:w-1/2 p-6 sm:p-8">
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-slate-900">
                    Login Admin
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Masuk untuk mengelola reservasi dan pengaturan hotel.
                </p>
            </div>

            {{-- Notifikasi error umum --}}
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 text-red-700 text-xs px-3 py-2">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-4 text-sm">
                @csrf

                {{-- Email --}}
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Email
                    </label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Password
                    </label>
                    <input type="password"
                           name="password"
                           required
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                </div>

                {{-- Remember me --}}
                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                        <input type="checkbox"
                               name="remember"
                               class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span>Ingat saya di perangkat ini</span>
                    </label>

                    {{-- Kalau nanti mau pakai fitur reset password, bisa aktifkan link di bawah --}}
                    {{-- <a href="#" class="text-xs text-blue-600 hover:text-blue-700">
                        Lupa password?
                    </a> --}}
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-lg
                                   bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">
                        Masuk ke Panel Admin
                    </button>
                </div>
            </form>

            <div class="mt-6 border-t border-slate-200 pt-4 text-[11px] text-slate-500">
                <p>
                    Halaman ini hanya untuk staf hotel yang memiliki akun admin.
                    Jika Anda adalah tamu dan ingin melakukan reservasi, silakan gunakan halaman
                    <a href="{{ route('booking.index') }}" class="text-blue-600 hover:text-blue-700">
                        pencarian kamar
                    </a>.
                </p>
            </div>
        </div>
    </div>

</body>
</html>
