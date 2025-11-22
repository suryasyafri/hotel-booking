{{-- resources/views/admin/packages/index.blade.php --}}
@extends('admin.layout')

@section('title', 'Paket Kamar')

@section('content')
    @php
        use Carbon\Carbon;

        $today = Carbon::today();
    @endphp

    <div class="mb-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">
                Paket Kamar
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Default menampilkan paket yang sedang berjalan. Gunakan filter untuk melihat paket yang akan datang atau sudah berakhir.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.packages.create') }}"
            class="inline-flex items-center px-3 py-2 rounded-lg bg-blue-600 text-white text-xs font-medium hover:bg-blue-700">
                + Tambah Paket
            </a>

            <a href="{{ route('admin.room_types.index') }}"
            class="inline-flex items-center px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">
                &larr; Kelola Tipe Kamar
            </a>
        </div>
    </div>

    {{-- ALERTS --}}
    @if (session('success'))
        <div class="mb-3 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-3 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800">
            {{ session('error') }}
        </div>
    @endif

    {{-- FILTER BAR --}}
    <div class="mb-4 rounded-xl border border-slate-200 bg-white p-4">
        <form method="GET"
              action="{{ route('admin.packages.index') }}"
              class="grid gap-3 md:grid-cols-6 items-end">
            {{-- Cari nama paket --}}
            <div class="md:col-span-2">
                <label class="block text-[11px] font-medium text-slate-600 mb-1">
                    Cari paket
                </label>
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Nama paket / deskripsi..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            {{-- Filter tipe kamar --}}
            <div>
                <label class="block text-[11px] font-medium text-slate-600 mb-1">
                    Tipe kamar
                </label>
                <select name="room_type_id"
                        class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                    <option value="">Semua</option>
                    @foreach ($roomTypes as $rt)
                        <option value="{{ $rt->id }}" {{ request('room_type_id') == $rt->id ? 'selected' : '' }}>
                            {{ $rt->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter breakfast --}}
            <div>
                <label class="block text-[11px] font-medium text-slate-600 mb-1">
                    Sarapan
                </label>
                <select name="includes_breakfast"
                        class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                    <option value="">Semua</option>
                    <option value="1" {{ request('includes_breakfast') === '1' ? 'selected' : '' }}>Termasuk sarapan</option>
                    <option value="0" {{ request('includes_breakfast') === '0' ? 'selected' : '' }}>Tanpa sarapan</option>
                </select>
            </div>

            {{-- Filter aktif --}}
            <div>
                <label class="block text-[11px] font-medium text-slate-600 mb-1">
                    Status aktif
                </label>
                <select name="active"
                        class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                    <option value="">Semua</option>
                    <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            {{-- Filter periode paket --}}
            <div>
                <label class="block text-[11px] font-medium text-slate-600 mb-1">
                    Periode paket
                </label>
                <select name="period"
                        class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                    <option value="current"  {{ ($periodFilter ?? 'current') === 'current' ? 'selected' : '' }}>Sedang berjalan (default)</option>
                    <option value="upcoming" {{ ($periodFilter ?? '') === 'upcoming' ? 'selected' : '' }}>Belum mulai (akan datang)</option>
                    <option value="ended"    {{ ($periodFilter ?? '') === 'ended' ? 'selected' : '' }}>Sudah berakhir</option>
                    <option value="all"      {{ ($periodFilter ?? '') === 'all' ? 'selected' : '' }}>Semua periode</option>
                </select>
            </div>

            <div class="md:col-span-6 flex flex-wrap gap-2 mt-2">
                <button type="submit"
                        class="inline-flex items-center px-4 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-medium hover:bg-blue-700">
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.packages.index') }}"
                   class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- LIST PAKET DALAM KARTU --}}
    @if ($packages->count() === 0)
        <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-xs text-slate-500">
            Belum ada paket kamar sesuai filter.
        </div>
    @else
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($packages as $pkg)
                @php
                    $room  = $pkg->roomType;
                    $from  = $pkg->valid_from;
                    $until = $pkg->valid_until;

                    // Tentukan status periode & warna badge
                    if (!$from && !$until) {
                        $periodLabel = 'Tanpa batasan tanggal khusus';
                        $periodClass = 'bg-slate-100 text-slate-700';
                    } else {
                        if ($until && $until->lt($today)) {
                            $periodLabel = 'Sudah berakhir';
                            $periodClass = 'bg-rose-50 text-rose-700';
                        } elseif ($from && $from->gt($today)) {
                            $periodLabel = 'Belum mulai';
                            $periodClass = 'bg-amber-50 text-amber-700';
                        } else {
                            $periodLabel = 'Sedang berjalan';
                            $periodClass = 'bg-emerald-50 text-emerald-700';
                        }
                    }

                    // Diskon dari publish ke selling
                    $discountPercent = null;
                    if ($pkg->publish_price_total > 0 && $pkg->selling_price_total < $pkg->publish_price_total) {
                        $discountPercent = round(100 * (1 - ($pkg->selling_price_total / $pkg->publish_price_total)));
                    }
                @endphp

                <div class="rounded-xl border border-slate-200 bg-white p-4 flex flex-col h-full">
                    {{-- HEADER --}}
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <div>
                            <div class="text-[11px] font-medium text-slate-500 uppercase tracking-wide">
                                {{ $room?->name ?? 'Tipe kamar dihapus' }}
                            </div>
                            <h2 class="text-sm font-semibold text-slate-900">
                                {{ $pkg->name }}
                            </h2>
                        </div>

                        <div class="flex flex-col items-end gap-1">
                            {{-- Badge aktif / nonaktif --}}
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium
                                {{ $pkg->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">
                                {{ $pkg->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>

                            {{-- Badge sarapan --}}
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium
                                {{ $pkg->includes_breakfast ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $pkg->includes_breakfast ? 'Termasuk sarapan' : 'Tanpa sarapan' }}
                            </span>
                        </div>
                    </div>

                    {{-- HARGA --}}
                    <div class="mb-3 flex items-end justify-between gap-2">
                        <div>
                            <div class="text-[11px] text-slate-500">Harga nett / malam</div>
                            <div class="text-lg font-bold text-blue-700">
                                Rp {{ number_format($pkg->selling_price_total, 0, ',', '.') }}
                            </div>

                            <div class="text-[11px] text-slate-400">
                                Publish:
                                <span class="line-through">
                                    Rp {{ number_format($pkg->publish_price_total, 0, ',', '.') }}
                                </span>
                                @if ($discountPercent)
                                    <span class="ml-1 inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">
                                        Disc {{ $discountPercent }}%
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="text-right">
                            @if ($pkg->min_nights || $pkg->max_nights)
                                <div class="text-[11px] text-slate-500">
                                    @if ($pkg->min_nights && $pkg->max_nights)
                                        Min {{ $pkg->min_nights }} / max {{ $pkg->max_nights }} malam
                                    @elseif ($pkg->min_nights)
                                        Min {{ $pkg->min_nights }} malam
                                    @else
                                        Max {{ $pkg->max_nights }} malam
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- PERIODE & DESKRIPSI --}}
                    <div class="mb-3 space-y-1">
                        <div class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium {{ $periodClass }}">
                            {{ $periodLabel }}
                        </div>

                        @if ($from || $until)
                            <div class="text-[11px] text-slate-500">
                                Periode:
                                @if ($from)
                                    {{ $from->format('d-m-Y') }}
                                @else
                                    &le;
                                @endif
                                &nbsp;&ndash;&nbsp;
                                @if ($until)
                                    {{ $until->format('d-m-Y') }}
                                @else
                                    &ge;
                                @endif
                            </div>
                        @else
                            <div class="text-[11px] text-slate-500">
                                Berlaku tanpa batasan tanggal khusus.
                            </div>
                        @endif

                        @if ($pkg->description)
                            <p class="text-[11px] text-slate-600">
                                {{ \Illuminate\Support\Str::limit($pkg->description, 140) }}
                            </p>
                        @endif
                    </div>

                    {{-- FOOTER BUTTONS --}}
                    <div class="mt-auto pt-3 border-t border-slate-200 flex flex-wrap gap-2 justify-between">
                        <a href="{{ route('admin.room_types.packages.index', $pkg->room_type_id) }}"
                           class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-[11px] font-medium text-slate-700 hover:bg-slate-50">
                            Kelola paket tipe ini
                        </a>

                        <a href="{{ route('admin.room_types.packages.edit', [$pkg->room_type_id, $pkg->id]) }}"
                           class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-600 text-[11px] font-medium text-white hover:bg-blue-700">
                            Edit paket
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
