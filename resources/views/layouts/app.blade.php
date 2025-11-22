<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Hotel')</title>

    {{-- Tailwind CDN sementara, supaya semua class Tailwind aktif --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Kalau nanti mau pakai Vite beneran, ini tetap boleh dibiarkan --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 antialiased">
<div class="min-h-screen flex flex-col">

    {{-- HEADER TAMU --}}
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-4">
            {{-- Logo / nama hotel --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-xs font-bold">
                    H
                </div>
                <div class="flex flex-col leading-tight">
                    <span class="text-sm font-semibold text-slate-900">
                        Hotel Anda
                    </span>
                    <span class="text-[11px] text-slate-500">
                        Online Booking System
                    </span>
                </div>
            </a>

            {{-- NAV MENU --}}
            <nav class="flex items-center gap-3 text-xs md:text-sm">
                {{-- Beranda --}}
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-slate-900' }}">
                    Beranda
                </a>

                {{-- Tentang Kami --}}
                <a href="{{ route('about') }}"
                   class="{{ request()->routeIs('about') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-slate-900' }}">
                    Tentang Kami
                </a>

                {{-- Fasilitas --}}
                <a href="{{ route('facilities') }}"
                   class="{{ request()->routeIs('facilities') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-slate-900' }}">
                    Fasilitas
                </a>

                {{-- Nearby Spot --}}
                <a href="{{ route('nearby') }}"
                   class="{{ request()->routeIs('nearby') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-slate-900' }}">
                    Nearby Spot
                </a>

                {{-- Kamar --}}
                <a href="{{ route('rooms.index') }}"
                   class="{{ request()->routeIs('rooms.*') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-slate-900' }}">
                    Kamar
                </a>

                {{-- Galeri --}}
                <a href="{{ route('gallery.index') }}"
                   class="{{ request()->routeIs('gallery.*') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-slate-900' }}">
                    Galeri
                </a>
                
            </nav>
        </div>
    </header>

    {{-- KONTEN --}}
    <main class="flex-1 w-full">
        <div class="max-w-6xl mx-auto px-4 py-4">
            @yield('content')
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="border-t border-slate-200 bg-white">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-2 flex-wrap text-[11px] text-slate-500">
            <span>&copy; {{ date('Y') }} Hotel Anda. Semua hak dilindungi.</span>

            <div class="flex items-center gap-3">
                <a href="{{ route('about') }}" class="hover:text-slate-800">
                    Tentang Kami
                </a>
                <a href="{{ route('promo.register') }}" class="hover:text-slate-800">
                    Daftar Promo
                </a>
            </div>
        </div>
    </footer>

</div>

@stack('scripts')
</body>
</html>
