{{-- resources/views/admin/layout.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Admin Panel') - Hotel Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.tailwindcss.com"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100">
    <div class="min-h-screen flex">

        {{-- SIDEBAR --}}
        <aside class="hidden md:flex md:flex-col w-60 bg-slate-900 text-slate-100">
            <div class="h-14 flex items-center px-4 border-b border-slate-800">
                <span class="font-semibold text-sm">
                    Hotel Admin
                </span>
            </div>

            <nav class="flex-1 px-3 py-3 space-y-1 text-sm">
                <a href="{{ route('admin.frontdesk.index') }}"
                class="flex items-center px-3 py-2 rounded-lg
                        {{ request()->routeIs('admin.frontdesk.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800/70' }}">
                    <span>Frontdesk</span>
                </a>

                <a href="{{ route('admin.reservations.index') }}"
                class="flex items-center px-3 py-2 rounded-lg
                        {{ request()->routeIs('admin.reservations.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800/70' }}">
                    <span>Reservasi</span>
                </a>

                {{-- MENU LAPORAN (baru) --}}
                <a href="{{ route('admin.reports.index') }}"
                class="flex items-center px-3 py-2 rounded-lg
                        {{ request()->routeIs('admin.reports.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800/70' }}">
                    <span>Laporan</span>
                </a>

                <a href="{{ route('admin.allotments.index') }}"
                class="flex items-center px-3 py-2 rounded-lg
                        {{ request()->routeIs('admin.allotments.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800/70' }}">
                    <span>Allotment</span>
                </a>

                <a href="{{ route('admin.packages.index') }}"
                class="flex items-center px-3 py-2 rounded-lg
                        {{ request()->routeIs('admin.packages.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800/70' }}">
                    <span>Paket Kamar</span>
                </a>

                <a href="{{ route('admin.promo_subscribers.index') }}"
                class="flex items-center px-3 py-2 rounded-lg
                        {{ request()->routeIs('admin.promo_subscribers.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800/70' }}">
                    <span>Promo Tamu</span>
                </a>


                <a href="{{ route('admin.room_types.index') }}"
                class="flex items-center px-3 py-2 rounded-lg
                        {{ request()->routeIs('admin.room_types.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800/70' }}">
                    <span>Tipe Kamar</span>
                </a>

                <a href="{{ route('admin.galleries.index') }}"
                class="flex items-center px-3 py-2 rounded-lg
                        {{ request()->routeIs('admin.galleries.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800/70' }}">
                    <span>Galeri</span>
                </a>
            </nav>

        </aside>

        {{-- KONTEN KANAN --}}
        <div class="flex-1 flex flex-col">

            {{-- HEADER --}}
            <header class="h-14 flex items-center justify-between px-4 border-b border-slate-200 bg-white">
                <div>
                    <div class="text-[11px] uppercase tracking-wide text-slate-400">
                        Admin Panel
                    </div>
                    <div class="text-sm font-semibold text-slate-800">
                        @yield('title', 'Dashboard')
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="text-xs text-slate-500">
                        Login sebagai <span class="font-semibold">Admin</span>
                    </span>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-md
                                       bg-rose-600 text-white hover:bg-rose-700">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            {{-- KONTEN UTAMA --}}
            <main class="p-4">
                @if (session('success'))
                    <div class="mb-3 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-800 text-xs px-3 py-2">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-3 rounded-lg border border-red-200 bg-red-50 text-red-700 text-xs px-3 py-2">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
