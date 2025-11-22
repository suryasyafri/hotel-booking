{{-- resources/views/admin/room_types/allotments/index.blade.php --}}
@extends('admin.layout')

@section('title', 'Allotment - ' . $roomType->name)

@section('content')
    @php
        use Carbon\Carbon;
        use Carbon\CarbonPeriod;

        $today  = Carbon::today();
        $period = CarbonPeriod::create($start, $end);
    @endphp

    <div class="mb-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">
                Allotment Kamar — {{ $roomType->name }}
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Atur jumlah kuota kamar per hari untuk tipe kamar ini.
            </p>
            <div class="mt-1 text-[11px] text-slate-500">
                Max {{ $roomType->max_guest }} tamu
                @if ($roomType->bed_type)
                    &middot; {{ $roomType->bed_type }}
                @endif
            </div>
        </div>

        <a href="{{ route('admin.room_types.index') }}"
           class="inline-flex items-center px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">
            &larr; Kembali ke Tipe Kamar
        </a>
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

    {{-- FILTER BULAN / TAHUN --}}
    <div class="mb-4 rounded-xl border border-slate-200 bg-white p-4">
        <form method="GET"
              action="{{ route('admin.room_types.allotments.index', $roomType->id) }}"
              class="grid gap-3 md:grid-cols-4 items-end">
            <div>
                <label class="block text-[11px] font-medium text-slate-600 mb-1">
                    Bulan
                </label>
                <input type="number"
                       name="month"
                       min="1" max="12"
                       value="{{ $month }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-[11px] font-medium text-slate-600 mb-1">
                    Tahun
                </label>
                <input type="number"
                       name="year"
                       value="{{ $year }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit"
                        class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-medium hover:bg-blue-700">
                    Lihat Bulan Ini
                </button>

                <a href="{{ route('admin.room_types.allotments.index', ['roomType' => $roomType->id]) }}"
                   class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">
                    Bulan Sekarang
                </a>
            </div>
        </form>
    </div>

    {{-- GENERATE / UPDATE RANGE --}}
    <div class="mb-4 rounded-xl border border-slate-200 bg-white p-4">
        <h2 class="text-sm font-semibold text-slate-800 mb-2">
            Generate / Update Allotment (Rentang Tanggal)
        </h2>
        <p class="text-[11px] text-slate-500 mb-3">
            Gunakan fitur ini untuk mengatur allotment beberapa hari sekaligus. Untuk tanggal yang sudah lewat,
            allotment tidak akan diubah.
        </p>

        <form method="POST"
              action="{{ route('admin.room_types.allotments.generate', $roomType->id) }}"
              class="grid gap-3 md:grid-cols-5 items-end">
            @csrf

            <div>
                <label class="block text-[11px] font-medium text-slate-600 mb-1">
                    Dari tanggal
                </label>
                <input type="date"
                       name="date_from"
                       required
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-[11px] font-medium text-slate-600 mb-1">
                    Sampai tanggal
                </label>
                <input type="date"
                       name="date_to"
                       required
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-[11px] font-medium text-slate-600 mb-1">
                    Allotment total / hari
                </label>
                <input type="number"
                       name="allotment_total"
                       min="0"
                       required
                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit"
                        class="inline-flex items-center px-4 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-medium hover:bg-emerald-700">
                    Generate / Update
                </button>
                <p class="text-[10px] text-slate-400 self-center">
                    *Tanggal yang sudah lewat akan di-skip otomatis.
                </p>
            </div>
        </form>
    </div>

    {{-- TABEL ALLOTMENT BULAN INI --}}
    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-200">
            <div>
                <h2 class="text-sm font-semibold text-slate-800">
                    Allotment Bulan {{ $start->translatedFormat('F Y') }}
                </h2>
                <p class="text-[11px] text-slate-500">
                    Klik angka di kolom "Allotment Total" untuk mengubah kuota harian (tanggal yang sudah lewat tidak bisa diubah).
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-xs text-left text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-3 py-2 font-semibold text-[11px] text-slate-500 uppercase">Tanggal</th>
                        <th class="px-3 py-2 font-semibold text-[11px] text-slate-500 uppercase text-center">Allotment Total</th>
                        <th class="px-3 py-2 font-semibold text-[11px] text-slate-500 uppercase text-center">Terjual</th>
                        <th class="px-3 py-2 font-semibold text-[11px] text-slate-500 uppercase text-center">Sisa</th>
                        <th class="px-3 py-2 font-semibold text-[11px] text-slate-500 uppercase text-center">Update</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($period as $d)
                        @php
                            $key    = $d->format('Y-m-d');
                            $row    = $allotments->get($key);
                            $sold   = $row?->allotment_sold ?? 0;
                            $total  = $row?->allotment_total ?? 0;
                            $remain = max(0, $total - $sold);

                            $isPast    = $d->lt($today);
                            $isToday   = $d->isSameDay($today);
                            $isWeekend = in_array($d->dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY]);

                            $rowBgClass =
                                $isPast
                                    ? 'bg-slate-50'
                                    : ($isToday
                                        ? 'bg-blue-50'
                                        : ($isWeekend ? 'bg-slate-50' : 'bg-white'));
                        @endphp

                        <tr class="border-b border-slate-100 {{ $rowBgClass }}">
                            {{-- TANGGAL --}}
                            <td class="px-3 py-2 align-top">
                                <div class="text-xs font-medium text-slate-800">
                                    {{ $d->format('d-m-Y') }}
                                </div>
                                <div class="text-[10px] text-slate-500">
                                    {{ $d->translatedFormat('l') }}
                                    @if ($isToday)
                                        <span class="ml-1 inline-flex items-center rounded-full bg-blue-100 px-2 py-0.5 text-[9px] font-medium text-blue-700">
                                            Hari ini
                                        </span>
                                    @elseif($isPast)
                                        <span class="ml-1 inline-flex items-center rounded-full bg-slate-200 px-2 py-0.5 text-[9px] font-medium text-slate-700">
                                            Lewat
                                        </span>
                                    @endif
                                </div>
                            </td>

                            {{-- TOTAL --}}
                            <td class="px-3 py-2 text-center align-middle">
                                <span class="inline-flex min-w-[40px] items-center justify-center rounded-md bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-800">
                                    {{ $total }}
                                </span>
                            </td>

                            {{-- TERJUAL --}}
                            <td class="px-3 py-2 text-center align-middle">
                                <span class="inline-flex min-w-[40px] items-center justify-center rounded-md bg-amber-50 px-2 py-1 text-xs font-semibold text-amber-700">
                                    {{ $sold }}
                                </span>
                            </td>

                            {{-- SISA --}}
                            <td class="px-3 py-2 text-center align-middle">
                                <span class="inline-flex min-w-[40px] items-center justify-center rounded-md px-2 py-1 text-xs font-semibold
                                    {{ $remain > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $remain }}
                                </span>
                            </td>

                            {{-- UPDATE --}}
                            <td class="px-3 py-2 text-center align-middle">
                                @if ($row && !$isPast)
                                    <form method="POST"
                                          action="{{ route('admin.room_types.allotments.update', [$roomType->id, $row->id]) }}"
                                          class="inline-flex items-center gap-1 justify-center">
                                        @csrf
                                        <input type="number"
                                               name="allotment_total"
                                               value="{{ $row->allotment_total }}"
                                               min="{{ $sold }}"
                                               class="w-16 rounded-lg border border-slate-300 px-2 py-1 text-[11px] focus:outline-none focus:ring-1 focus:ring-blue-500">
                                        <button type="submit"
                                                class="inline-flex items-center px-2 py-1 rounded-lg bg-blue-600 text-white text-[11px] font-medium hover:bg-blue-700">
                                            Simpan
                                        </button>
                                    </form>
                                @elseif ($row && $isPast)
                                    <span class="text-[10px] text-slate-400 italic">
                                        Tidak bisa diubah
                                    </span>
                                @else
                                    <span class="text-[10px] text-slate-400 italic">
                                        Belum ada allotment
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
