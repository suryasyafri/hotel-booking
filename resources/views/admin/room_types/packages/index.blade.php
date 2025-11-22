{{-- resources/views/admin/room_types/packages/index.blade.php --}}
@extends('admin.layout')

@section('title', 'Paket - ' . $roomType->name)

@section('content')
    {{-- DEBUG: hapus kalau sudah yakin --}}
    {{-- <div class="mb-2 text-[10px] text-amber-600">VIEW: admin/room_types/packages/index.blade.php</div> --}}

    <div class="mb-4 flex items-center justify-between gap-2">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">
                Paket untuk {{ $roomType->name }}
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Kelola paket harga khusus untuk tipe kamar ini.
            </p>
        </div>

        <a href="{{ route('admin.room_types.index') }}"
           class="inline-flex items-center px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">
            &larr; Kembali ke Tipe Kamar
        </a>
    </div>

    <div class="mb-3 flex justify-between items-center">
        <div class="text-xs text-slate-500">
            <span class="font-semibold text-slate-800">{{ $roomType->name }}</span>
            @if ($roomType->bed_type)
                &middot; {{ $roomType->bed_type }}
            @endif
            &middot; Max {{ $roomType->max_guest }} tamu
        </div>

        <a href="{{ route('admin.room_types.packages.create', $roomType->id) }}"
           class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-medium hover:bg-blue-700">
            + Tambah Paket
        </a>
    </div>

    @if ($packages->isEmpty())
        <div class="rounded-xl border border-slate-200 bg-white p-4 text-xs text-slate-500">
            Belum ada paket untuk tipe kamar ini.
            Gunakan tombol <span class="font-semibold">“Tambah Paket”</span> untuk membuat paket baru.
        </div>
    @else
        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
            @php
                $today = \Carbon\Carbon::today();
            @endphp

            @foreach ($packages as $pkg)
                @php
                    $from = $pkg->valid_from ? $pkg->valid_from->format('d-m-Y') : null;
                    $until = $pkg->valid_until ? $pkg->valid_until->format('d-m-Y') : null;

                    $isCurrent = $pkg->is_active
                        && (!$pkg->valid_from || $pkg->valid_from->lte($today))
                        && (!$pkg->valid_until || $pkg->valid_until->gte($today));

                    if (! $pkg->is_active) {
                        $statusText  = 'Nonaktif';
                        $statusClass = 'bg-slate-100 text-slate-500 border border-slate-200';
                    } elseif ($pkg->valid_until && $pkg->valid_until->lt($today)) {
                        $statusText  = 'Sudah berakhir';
                        $statusClass = 'bg-red-50 text-red-600 border border-red-100';
                    } elseif ($isCurrent) {
                        $statusText  = 'Sedang berjalan';
                        $statusClass = 'bg-emerald-50 text-emerald-700 border border-emerald-100';
                    } else {
                        $statusText  = 'Akan datang';
                        $statusClass = 'bg-blue-50 text-blue-700 border border-blue-100';
                    }
                @endphp

                <div class="flex flex-col h-full rounded-xl border border-slate-200 bg-white shadow-sm p-4">
                    {{-- HEADER: Nama Paket + Status --}}
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="text-[11px] uppercase tracking-wide text-slate-400">
                                Paket Kamar
                            </div>
                            <div class="mt-0.5 text-sm font-semibold text-slate-900">
                                {{ $pkg->name }}
                            </div>

                            <div class="mt-1 flex flex-wrap items-center gap-1">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-50 text-[10px] text-slate-600 border border-slate-200">
                                    ID: {{ $pkg->id }}
                                </span>

                                @if ($pkg->promo_label)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-amber-50 text-[10px] text-amber-700 border border-amber-100">
                                        {{ $pkg->promo_label }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium {{ $statusClass }}">
                            {{ $statusText }}
                        </span>
                    </div>

                    {{-- HARGA --}}
                    <div class="mt-3 border-t border-dashed border-slate-200 pt-3">
                        <div class="flex items-end justify-between gap-2">
                            <div>
                                <div class="text-[11px] text-slate-500">
                                    Nett / malam
                                </div>
                                <div class="text-base font-semibold text-blue-700">
                                    Rp {{ number_format($pkg->selling_price_total, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="text-right">
                                <div class="text-[10px] text-slate-400">
                                    Publish / malam
                                </div>
                                <div class="text-xs text-slate-700 line-through">
                                    Rp {{ number_format($pkg->publish_price_total, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- INFO / FASILITAS --}}
                    <div class="mt-3 space-y-2 text-[11px] text-slate-700">
                        <div class="flex flex-wrap gap-1">
                            @if ($pkg->includes_breakfast)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100">
                                    Include breakfast
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-50 text-slate-500 border border-slate-200">
                                    Tanpa breakfast
                                </span>
                            @endif

                            @if ($pkg->min_nights)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-50 text-slate-600 border border-slate-200">
                                    Min {{ $pkg->min_nights }} malam
                                </span>
                            @endif

                            @if ($pkg->max_nights)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-50 text-slate-600 border border-slate-200">
                                    Max {{ $pkg->max_nights }} malam
                                </span>
                            @endif
                        </div>

                        @if ($pkg->description)
                            <div class="text-[11px] text-slate-600">
                                {{ $pkg->description }}
                            </div>
                        @else
                            <div class="text-[11px] text-slate-400">
                                Tidak ada keterangan tambahan.
                            </div>
                        @endif
                    </div>

                    {{-- MASA BERLAKU --}}
                    <div class="mt-3 border-t border-dashed border-slate-200 pt-3 text-[11px] text-slate-600">
                        <div class="font-medium text-slate-700 mb-0.5">
                            Masa berlaku
                        </div>
                        @if ($from || $until)
                            <div>
                                {{ $from ?? 'Tanpa awal' }} &ndash; {{ $until ?? 'Tanpa akhir' }}
                            </div>
                        @else
                            <div class="text-slate-400">
                                Tanpa batasan tanggal khusus.
                            </div>
                        @endif
                    </div>

                    {{-- AKSI --}}
                    <div class="mt-4 flex items-center justify-between gap-2">
                        <a href="{{ route('admin.room_types.packages.edit', [$roomType->id, $pkg->id]) }}"
                           class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-medium hover:bg-blue-700">
                            Edit Paket
                        </a>

                        {{-- Toggle aktif / nonaktif --}}
                        <form method="POST"
                            action="{{ route('admin.room_types.packages.toggleActive', [$pkg->room_type_id, $pkg->id]) }}"
                            style="display:inline;">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center px-2 py-1 text-xs font-medium rounded {{ $pkg->is_active ? 'bg-yellow-500 text-white' : 'bg-green-600 text-white' }}"
                                    onclick="return confirm('Ubah status paket ini?');">
                                {{ $pkg->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>

                        {{-- Duplikat paket --}}
                        <form method="POST"
                            action="{{ route('admin.room_types.packages.duplicate', [$pkg->room_type_id, $pkg->id]) }}"
                            style="display:inline;">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center px-2 py-1 text-xs font-medium rounded bg-gray-700 text-white hover:bg-gray-800"
                                    onclick="return confirm('Duplikat paket ini?');">
                                Duplikat
                            </button>
                        </form>

                        <form method="POST"
                              action="{{ route('admin.room_types.packages.destroy', [$roomType->id, $pkg->id]) }}"
                              onsubmit="return confirm('Hapus paket ini?')">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-rose-50 text-rose-600 text-xs font-medium hover:bg-rose-100">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
