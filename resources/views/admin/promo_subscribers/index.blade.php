@extends('admin.layout')

@section('title', 'Promo Tamu')

@section('content')
    <div class="mb-4 flex items-center justify-between gap-2">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">
                Daftar Tamu Promo
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Data tamu yang mendaftar untuk menerima promo & penawaran khusus.
            </p>
        </div>

        <form method="GET" action="{{ route('admin.promo_subscribers.index') }}" class="flex flex-wrap items-center gap-2 text-xs">
            {{-- Search kata kunci --}}
            <input
                type="text"
                name="q"
                value="{{ $q }}"
                placeholder="Cari nama / email / no HP..."
                class="rounded-md border border-slate-300 px-2.5 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
            >

            {{-- Filter channel --}}
            <select
                name="channel"
                class="rounded-md border border-slate-300 px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
            >
                <option value="">Semua Channel</option>
                <option value="email" {{ ($channel ?? '') === 'email' ? 'selected' : '' }}>Email</option>
                <option value="whatsapp" {{ ($channel ?? '') === 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                <option value="both" {{ ($channel ?? '') === 'both' ? 'selected' : '' }}>Email & WhatsApp</option>
            </select>

            {{-- Filter status --}}
            <select
                name="status"
                class="rounded-md border border-slate-300 px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
            >
                <option value="">Semua Status</option>
                <option value="active" {{ ($status ?? '') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ ($status ?? '') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>

            {{-- Tombol Cari --}}
            <button type="submit"
                    class="px-3 py-1.5 rounded-md bg-blue-600 text-white text-xs font-medium hover:bg-blue-700">
                Terapkan
            </button>

            {{-- Tombol Reset --}}
            @if ($q || $channel || $status)
                <a href="{{ route('admin.promo_subscribers.index') }}"
                class="px-3 py-1.5 rounded-md border border-slate-300 text-xs text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            @endif
        </form>


        {{-- Tombol export (ikut query filter jika ada) --}}
        <a href="{{ route('admin.promo_subscribers.export', request()->query()) }}"
           class="inline-flex items-center px-3 py-1.5 rounded-md border border-slate-300 text-xs text-slate-700 hover:bg-slate-50">
            Export CSV
        </a>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-3 py-2 text-left font-semibold text-slate-600">#</th>
                    <th class="px-3 py-2 text-left font-semibold text-slate-600">Nama</th>
                    <th class="px-3 py-2 text-left font-semibold text-slate-600">Email</th>
                    <th class="px-3 py-2 text-left font-semibold text-slate-600">No HP</th>
                    <th class="px-3 py-2 text-left font-semibold text-slate-600">Channel</th>
                    <th class="px-3 py-2 text-left font-semibold text-slate-600">Status</th>
                    <th class="px-3 py-2 text-left font-semibold text-slate-600">Tanggal Daftar</th>
                    <th class="px-3 py-2 text-left">Aksi</th> {{-- ➕ --}}
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
            @forelse ($subscribers as $index => $sub)
                <tr>
                    <td class="px-3 py-2 align-top">
                        {{ $subscribers->firstItem() + $index }}
                    </td>
                    <td class="px-3 py-2 align-top">
                        {{ $sub->full_name }}
                    </td>
                    <td class="px-3 py-2 align-top">
                        {{ $sub->email }}
                    </td>
                    <td class="px-3 py-2 align-top">
                        {{ $sub->phone ?: '-' }}
                    </td>
                    <td class="px-3 py-2 align-top">
                        @switch($sub->preferred_channel)
                            @case('email') Email @break
                            @case('whatsapp') WhatsApp @break
                            @case('both') Email & WhatsApp @break
                            @default -
                        @endswitch
                    </td>
                    <td class="px-3 py-2 align-top">
                        @if ($sub->is_active && $sub->accepts_promo)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] bg-emerald-50 text-emerald-700">
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] bg-slate-100 text-slate-600">
                                Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="px-3 py-2 align-top">
                        {{ optional($sub->created_at)->format('d M Y H:i') }}
                    </td>

                    {{-- ➕ Kolom Aksi --}}
                    <td class="px-3 py-2 align-top">
                        <form action="{{ route('admin.promo_subscribers.toggle', $sub) }}"
                            method="POST"
                            onsubmit="return confirm('Ubah status promo tamu ini?');">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px]
                                        {{ $sub->is_active ? 'bg-slate-100 text-slate-700 hover:bg-slate-200' : 'bg-emerald-600 text-white hover:bg-emerald-700' }}">
                                {{ $sub->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-3 py-6 text-center text-xs text-slate-500">
                        Belum ada data tamu promo.
                    </td>
                </tr>
            @endforelse
            </tbody>

        </table>
    </div>

    <div class="mt-3">
        {{ $subscribers->links() }}
    </div>
@endsection
