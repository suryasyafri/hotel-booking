{{-- resources/views/admin/reports/daily.blade.php --}}
@extends('admin.layout')

@section('title', 'Laporan Harian')

@section('content')
    @php
        use Carbon\Carbon;
    @endphp

    <div class="mb-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">
                Laporan Harian
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Ringkasan kedatangan, keberangkatan, dan tamu menginap pada tanggal tertentu.
            </p>
        </div>

        <form method="GET"
              action="{{ route('admin.reports.daily') }}"
              class="flex items-center gap-2">
            <label class="text-xs text-slate-600">
                Tanggal:
            </label>
            <input type="date"
                   name="date"
                   value="{{ $date->toDateString() }}"
                   class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
            <button type="submit"
                    class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-medium hover:bg-blue-700">
                Tampilkan
            </button>
        </form>
    </div>

    {{-- SUMMARY --}}
    <div class="grid gap-3 md:grid-cols-3 mb-5">
        <div class="rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3">
            <div class="text-[11px] text-emerald-700 font-medium uppercase mb-1">
                Kedatangan (Arrivals)
            </div>
            <div class="text-2xl font-bold text-emerald-900">
                {{ $summary['arrivals_count'] }}
            </div>
            <div class="text-[11px] text-emerald-700">
                Tamu yang dijadwalkan check-in
            </div>
        </div>

        <div class="rounded-xl border border-amber-100 bg-amber-50 px-4 py-3">
            <div class="text-[11px] text-amber-800 font-medium uppercase mb-1">
                Keberangkatan (Departures)
            </div>
            <div class="text-2xl font-bold text-amber-900">
                {{ $summary['departures_count'] }}
            </div>
            <div class="text-[11px] text-amber-800">
                Tamu yang dijadwalkan check-out
            </div>
        </div>

        <div class="rounded-xl border border-blue-100 bg-blue-50 px-4 py-3">
            <div class="text-[11px] text-blue-800 font-medium uppercase mb-1">
                In House
            </div>
            <div class="text-2xl font-bold text-blue-900">
                {{ $summary['inhouse_count'] }}
            </div>
            <div class="text-[11px] text-blue-800">
                Tamu yang sedang menginap
            </div>
        </div>
    </div>

    {{-- ARRIVALS --}}
    <div class="mb-6">
        <div class="flex items-center justify-between mb-2">
            <h2 class="text-sm font-semibold text-slate-800">
                Kedatangan (Arrivals) – {{ $date->format('d-m-Y') }}
            </h2>
        </div>

        @if ($arrivals->isEmpty())
            <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 p-3 text-xs text-slate-500">
                Belum ada tamu yang dijadwalkan check-in pada tanggal ini.
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
                <table class="min-w-full text-xs">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-3 py-2 text-left font-semibold">Kode</th>
                            <th class="px-3 py-2 text-left font-semibold">Tamu</th>
                            <th class="px-3 py-2 text-left font-semibold">Kamar</th>
                            <th class="px-3 py-2 text-left font-semibold">Paket</th>
                            <th class="px-3 py-2 text-left font-semibold">Malam</th>
                            <th class="px-3 py-2 text-left font-semibold">Tamu</th>
                            <th class="px-3 py-2 text-left font-semibold">Status</th>
                            <th class="px-3 py-2 text-left font-semibold"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($arrivals as $res)
                            <tr class="hover:bg-slate-50">
                                <td class="px-3 py-2 align-top">
                                    <div class="font-semibold text-slate-800">
                                        {{ $res->reservation_code }}
                                    </div>
                                    <div class="text-[11px] text-slate-500">
                                        Dibuat: {{ optional($res->created_at)->format('d-m-Y H:i') }}
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <div class="text-slate-800 font-medium">
                                        {{ $res->guest->full_name ?? '-' }}
                                    </div>
                                    <div class="text-[11px] text-slate-500">
                                        {{ $res->guest->phone ?? '' }}
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    {{ $res->roomType->name ?? '-' }}
                                </td>
                                <td class="px-3 py-2 align-top">
                                    {{ $res->package_name_snapshot ?? $res->package->name ?? '-' }}
                                </td>
                                <td class="px-3 py-2 align-top">
                                    {{ $res->nights }} malam
                                </td>
                                <td class="px-3 py-2 align-top">
                                    {{ $res->adult_count }} dewasa
                                    @if ($res->child_count)
                                        , {{ $res->child_count }} anak
                                    @endif
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium
                                        @switch($res->status_reservation)
                                            @case('confirmed') bg-emerald-50 text-emerald-700 @break
                                            @case('checked_in') bg-blue-50 text-blue-700 @break
                                            @case('checked_out') bg-slate-100 text-slate-700 @break
                                            @case('pending') bg-amber-50 text-amber-700 @break
                                            @default bg-slate-100 text-slate-600
                                        @endswitch">
                                        {{ ucfirst(str_replace('_', ' ', $res->status_reservation)) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 align-top text-right">
                                    <a href="{{ route('admin.reservations.show', $res->id) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-[11px] font-medium text-slate-700 hover:bg-slate-50">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- DEPARTURES --}}
    <div class="mb-6">
        <div class="flex items-center justify-between mb-2">
            <h2 class="text-sm font-semibold text-slate-800">
                Keberangkatan (Departures) – {{ $date->format('d-m-Y') }}
            </h2>
        </div>

        @if ($departures->isEmpty())
            <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 p-3 text-xs text-slate-500">
                Belum ada tamu yang dijadwalkan check-out pada tanggal ini.
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
                <table class="min-w-full text-xs">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-3 py-2 text-left font-semibold">Kode</th>
                            <th class="px-3 py-2 text-left font-semibold">Tamu</th>
                            <th class="px-3 py-2 text-left font-semibold">Kamar</th>
                            <th class="px-3 py-2 text-left font-semibold">Paket</th>
                            <th class="px-3 py-2 text-left font-semibold">Malam</th>
                            <th class="px-3 py-2 text-left font-semibold">Tamu</th>
                            <th class="px-3 py-2 text-left font-semibold">Status</th>
                            <th class="px-3 py-2 text-left font-semibold"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($departures as $res)
                            <tr class="hover:bg-slate-50">
                                <td class="px-3 py-2 align-top">
                                    <div class="font-semibold text-slate-800">
                                        {{ $res->reservation_code }}
                                    </div>
                                    <div class="text-[11px] text-slate-500">
                                        Dibuat: {{ optional($res->created_at)->format('d-m-Y H:i') }}
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <div class="text-slate-800 font-medium">
                                        {{ $res->guest->full_name ?? '-' }}
                                    </div>
                                    <div class="text-[11px] text-slate-500">
                                        {{ $res->guest->phone ?? '' }}
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    {{ $res->roomType->name ?? '-' }}
                                </td>
                                <td class="px-3 py-2 align-top">
                                    {{ $res->package_name_snapshot ?? $res->package->name ?? '-' }}
                                </td>
                                <td class="px-3 py-2 align-top">
                                    {{ $res->nights }} malam
                                </td>
                                <td class="px-3 py-2 align-top">
                                    {{ $res->adult_count }} dewasa
                                    @if ($res->child_count)
                                        , {{ $res->child_count }} anak
                                    @endif
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium
                                        @switch($res->status_reservation)
                                            @case('confirmed') bg-emerald-50 text-emerald-700 @break
                                            @case('checked_in') bg-blue-50 text-blue-700 @break
                                            @case('checked_out') bg-slate-100 text-slate-700 @break
                                            @case('pending') bg-amber-50 text-amber-700 @break
                                            @default bg-slate-100 text-slate-600
                                        @endswitch">
                                        {{ ucfirst(str_replace('_', ' ', $res->status_reservation)) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 align-top text-right">
                                    <a href="{{ route('admin.reservations.show', $res->id) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-[11px] font-medium text-slate-700 hover:bg-slate-50">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- IN HOUSE --}}
    <div class="mb-4">
        <div class="flex items-center justify-between mb-2">
            <h2 class="text-sm font-semibold text-slate-800">
                Tamu Menginap (In House) – {{ $date->format('d-m-Y') }}
            </h2>
        </div>

        @if ($inHouse->isEmpty())
            <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 p-3 text-xs text-slate-500">
                Tidak ada tamu yang sedang menginap pada tanggal ini.
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
                <table class="min-w-full text-xs">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-3 py-2 text-left font-semibold">Kode</th>
                            <th class="px-3 py-2 text-left font-semibold">Tamu</th>
                            <th class="px-3 py-2 text-left font-semibold">Kamar</th>
                            <th class="px-3 py-2 text-left font-semibold">Check-in</th>
                            <th class="px-3 py-2 text-left font-semibold">Check-out</th>
                            <th class="px-3 py-2 text-left font-semibold">Malam</th>
                            <th class="px-3 py-2 text-left font-semibold">Status</th>
                            <th class="px-3 py-2 text-left font-semibold"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($inHouse as $res)
                            <tr class="hover:bg-slate-50">
                                <td class="px-3 py-2 align-top">
                                    <div class="font-semibold text-slate-800">
                                        {{ $res->reservation_code }}
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <div class="text-slate-800 font-medium">
                                        {{ $res->guest->full_name ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    {{ $res->roomType->name ?? '-' }}
                                </td>
                                <td class="px-3 py-2 align-top">
                                    {{ \Carbon\Carbon::parse($res->check_in_date)->format('d-m-Y') }}
                                </td>
                                <td class="px-3 py-2 align-top">
                                    {{ \Carbon\Carbon::parse($res->check_out_date)->format('d-m-Y') }}
                                </td>
                                <td class="px-3 py-2 align-top">
                                    {{ $res->nights }} malam
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium
                                        @switch($res->status_reservation)
                                            @case('confirmed') bg-emerald-50 text-emerald-700 @break
                                            @case('checked_in') bg-blue-50 text-blue-700 @break
                                            @case('checked_out') bg-slate-100 text-slate-700 @break
                                            @case('pending') bg-amber-50 text-amber-700 @break
                                            @default bg-slate-100 text-slate-600
                                        @endswitch">
                                        {{ ucfirst(str_replace('_', ' ', $res->status_reservation)) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 align-top text-right">
                                    <a href="{{ route('admin.reservations.show', $res->id) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-[11px] font-medium text-slate-700 hover:bg-slate-50">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
