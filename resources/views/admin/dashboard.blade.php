{{-- resources/views/admin/dashboard.blade.php --}}
@extends('admin.layout')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-800">Admin Dashboard</h1>
            <p class="text-xs text-slate-500 mt-1">
                Tanggal: {{ \Carbon\Carbon::parse($today)->format('d-m-Y') }}
            </p>
        </div>
    </div>

    {{-- STAT KECIL --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
            <p class="text-[11px] uppercase tracking-wide text-slate-500">
                Reservasi dibuat hari ini
            </p>
            <p class="mt-1 text-2xl font-bold text-slate-900">
                {{ $totalReservationsToday }}
            </p>
            <p class="mt-1 text-xs text-slate-400">
                Semua channel
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
            <p class="text-[11px] uppercase tracking-wide text-slate-500">
                Arrival hari ini
            </p>
            <p class="mt-1 text-2xl font-bold text-slate-900">
                {{ $arrivalToday }}
            </p>
            <p class="mt-1 text-xs text-slate-400">
                Check-in date = hari ini
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
            <p class="text-[11px] uppercase tracking-wide text-slate-500">
                In-house sekarang
            </p>
            <p class="mt-1 text-2xl font-bold text-slate-900">
                {{ $inHouseToday }}
            </p>
            <p class="mt-1 text-xs text-slate-400">
                Status checked-in
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
            <p class="text-[11px] uppercase tracking-wide text-slate-500">
                Reservasi belum dibayar
            </p>
            <p class="mt-1 text-2xl font-bold text-slate-900">
                {{ $unpaidCount }}
            </p>
            <p class="mt-1 text-xs text-slate-400">
                Payment status: unpaid
            </p>
        </div>
    </div>

    {{-- MENU UTAMA --}}
    <div class="rounded-xl border border-slate-200 bg-white px-4 py-4">
        <h2 class="text-base font-semibold text-slate-800 mb-3">
            Menu Utama
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('admin.frontdesk.index') }}"
               class="block rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3 hover:bg-slate-100 hover:shadow-sm transition">
                <div class="font-semibold text-sm text-slate-800">
                    Front Desk
                </div>
                <div class="mt-1 text-xs text-slate-500">
                    Lihat arrival, in-house, dan departure hari ini. Check-in / check-out cepat.
                </div>
            </a>

            <a href="{{ route('admin.reservations.index') }}"
               class="block rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3 hover:bg-slate-100 hover:shadow-sm transition">
                <div class="font-semibold text-sm text-slate-800">
                    Daftar Reservasi
                </div>
                <div class="mt-1 text-xs text-slate-500">
                    Lihat semua reservasi, filter status, dan kelola detail tamu.
                </div>
            </a>

            <a href="{{ route('admin.room_types.index') }}"
               class="block rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3 hover:bg-slate-100 hover:shadow-sm transition">
                <div class="font-semibold text-sm text-slate-800">
                    Tipe Kamar & Paket
                </div>
                <div class="mt-1 text-xs text-slate-500">
                    Kelola tipe kamar, paket harga, dan info kapasitas.
                </div>
            </a>

            <a href="{{ route('admin.galleries.index') }}"
               class="block rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3 hover:bg-slate-100 hover:shadow-sm transition">
                <div class="font-semibold text-sm text-slate-800">
                    Galeri Hotel
                </div>
                <div class="mt-1 text-xs text-slate-500">
                    Kelola kategori & foto/video: kamar, lobby, meeting room, dll.
                </div>
            </a>

            <a href="{{ route('admin.settings.hotel.edit') }}"
               class="block rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3 hover:bg-slate-100 hover:shadow-sm transition">
                <div class="font-semibold text-sm text-slate-800">
                    Pengaturan Hotel
                </div>
                <div class="mt-1 text-xs text-slate-500">
                    Nama hotel, alamat, kontak, pajak & service, logo, favicon.
                </div>
            </a>
        </div>
    </div>
@endsection
