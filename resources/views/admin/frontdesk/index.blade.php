{{-- resources/views/admin/frontdesk/index.blade.php --}}
@extends('admin.layout')

@section('title', 'Front Desk')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-800">Front Desk</h1>
            <p class="text-xs text-slate-500 mt-1">
                Tanggal operasi: {{ $date->format('d-m-Y') }}
            </p>
        </div>
    </div>

    @php
        $statusOptions = [
            'pending'     => 'Pending',
            'confirmed'   => 'Confirmed',
            'checked_in'  => 'Checked In',
            'checked_out' => 'Checked Out',
            'canceled'    => 'Canceled',
            'no_show'     => 'No Show',
        ];

        $paymentStatusOptions = [
            'unpaid'   => 'Unpaid',
            'pending'  => 'Pending',
            'paid'     => 'Paid',
            'failed'   => 'Failed',
            'refunded' => 'Refunded',
        ];

        $arrivalCount    = $arrivals->count();
        $arrivalRooms    = $arrivals->sum('room_quantity') ?: $arrivalCount;

        $inHouseCount    = $inHouse->count();
        $inHouseRooms    = $inHouse->sum('room_quantity') ?: $inHouseCount;

        $departureCount  = $departures->count();
        $departureRooms  = $departures->sum('room_quantity') ?: $departureCount;

        $statusBadgeClass = function(string $status): string {
            return match ($status) {
                'pending'     => 'bg-yellow-100 text-yellow-800',
                'confirmed'   => 'bg-emerald-100 text-emerald-800',
                'checked_in'  => 'bg-blue-100 text-blue-800',
                'checked_out' => 'bg-slate-200 text-slate-800',
                'canceled'    => 'bg-red-100 text-red-800',
                'no_show'     => 'bg-red-100 text-red-800',
                default       => 'bg-slate-100 text-slate-800',
            };
        };

        $paymentBadgeClass = function(string $pay): string {
            return match ($pay) {
                'unpaid'   => 'bg-red-100 text-red-800',
                'pending'  => 'bg-yellow-100 text-yellow-800',
                'paid'     => 'bg-emerald-100 text-emerald-800',
                'failed'   => 'bg-red-100 text-red-800',
                'refunded' => 'bg-sky-100 text-sky-800',
                default    => 'bg-slate-100 text-slate-800',
            };
        };
    @endphp

    {{-- FILTER TANGGAL --}}
    <div class="mb-4 rounded-xl border border-slate-200 bg-white px-4 py-3">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="date" class="block text-xs font-medium text-slate-700 mb-1">
                    Tanggal operasi front desk
                </label>
                <input type="date"
                       id="date"
                       name="date"
                       value="{{ $date->toDateString() }}"
                       class="border border-slate-300 rounded-md px-2 py-1 text-sm focus:outline-none focus:ring focus:ring-blue-200">
            </div>

            <div>
                <button type="submit"
                        class="mt-5 inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-md bg-blue-600 text-white hover:bg-blue-700">
                    Ubah tanggal
                </button>
            </div>
        </form>
    </div>

    {{-- RINGKASAN ATAS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
            <p class="text-[11px] uppercase tracking-wide text-slate-500">
                Arrival hari ini
            </p>
            <p class="mt-1 text-2xl font-bold text-slate-900">
                {{ $arrivalCount }}
            </p>
            <p class="mt-1 text-xs text-slate-400">
                {{ $arrivalRooms }} kamar
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
            <p class="text-[11px] uppercase tracking-wide text-slate-500">
                In-house
            </p>
            <p class="mt-1 text-2xl font-bold text-slate-900">
                {{ $inHouseCount }}
            </p>
            <p class="mt-1 text-xs text-slate-400">
                {{ $inHouseRooms }} kamar
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
            <p class="text-[11px] uppercase tracking-wide text-slate-500">
                Departure hari ini
            </p>
            <p class="mt-1 text-2xl font-bold text-slate-900">
                {{ $departureCount }}
            </p>
            <p class="mt-1 text-xs text-slate-400">
                {{ $departureRooms }} kamar
            </p>
        </div>
    </div>

    {{-- SECTION: ARRIVALS --}}
    <div class="mb-6 rounded-xl border border-slate-200 bg-white px-4 py-4">
        <h2 class="text-base font-semibold text-slate-800 mb-3">
            Arrival hari ini
        </h2>

        @if ($arrivals->isEmpty())
            <p class="text-xs text-slate-500">
                Tidak ada tamu arrival untuk tanggal ini.
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-xs">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-3 py-2 text-left font-semibold">Kode / Waktu</th>
                            <th class="px-3 py-2 text-left font-semibold">Tamu</th>
                            <th class="px-3 py-2 text-left font-semibold">Kamar</th>
                            <th class="px-3 py-2 text-left font-semibold">Durasi</th>
                            <th class="px-3 py-2 text-left font-semibold">Status</th>
                            <th class="px-3 py-2 text-left font-semibold">Pembayaran</th>
                            <th class="px-3 py-2 text-left font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($arrivals as $res)
                            @php
                                $status = $res->status_reservation ?? 'pending';
                                $pay    = $res->payment_status ?? 'unpaid';
                            @endphp
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-3 py-2 align-top">
                                    <div class="font-semibold text-slate-800 text-[13px]">
                                        {{ $res->reservation_code }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        Dibuat: {{ $res->created_at?->format('d-m-Y H:i') }}
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <div class="text-[13px] text-slate-800">
                                        {{ $res->guest->full_name ?? '-' }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $res->guest->email ?? '' }}
                                        @if ($res->guest?->phone)
                                            <br>{{ $res->guest->phone }}
                                        @endif
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <div class="text-[13px] text-slate-800">
                                        {{ $res->roomType->name ?? '-' }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $res->room_quantity ?? 1 }} kamar
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <div class="text-[13px] text-slate-800">
                                        {{ \Carbon\Carbon::parse($res->check_in_date)->format('d-m-Y') }}
                                        &rarr;
                                        {{ \Carbon\Carbon::parse($res->check_out_date)->format('d-m-Y') }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $res->nights }} malam
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $statusBadgeClass($status) }}">
                                        {{ $statusOptions[$status] ?? ucfirst($status) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $paymentBadgeClass($pay) }}">
                                        {{ $paymentStatusOptions[$pay] ?? ucfirst($pay) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 align-top space-y-1.5">
                                    <a href="{{ route('admin.reservations.show', ['id' => $res->id, 'from' => 'frontdesk', 'date' => $date->toDateString()]) }}"
                                       class="inline-flex items-center px-2.5 py-1 text-[11px] rounded-md border border-slate-300 bg-white hover:bg-slate-50">
                                        Detail
                                    </a>

                                    @if (in_array($status, ['pending', 'confirmed'], true))
                                        <form method="POST"
                                              action="{{ route('admin.reservations.updateStatus', $res->id) }}">
                                            @csrf
                                            <input type="hidden" name="status_reservation" value="checked_in">
                                            <input type="hidden" name="from" value="frontdesk">
                                            <input type="hidden" name="date" value="{{ $date->toDateString() }}">
                                            <button type="submit"
                                                    class="inline-flex items-center px-2.5 py-1 text-[11px] rounded-md bg-blue-600 text-white hover:bg-blue-700">
                                                Check-in
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- SECTION: IN-HOUSE --}}
    <div class="mb-6 rounded-xl border border-slate-200 bg-white px-4 py-4">
        <h2 class="text-base font-semibold text-slate-800 mb-3">
            In-house
        </h2>

        @if ($inHouse->isEmpty())
            <p class="text-xs text-slate-500">
                Tidak ada tamu in-house untuk tanggal ini.
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-xs">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-3 py-2 text-left font-semibold">Kode / Waktu</th>
                            <th class="px-3 py-2 text-left font-semibold">Tamu</th>
                            <th class="px-3 py-2 text-left font-semibold">Kamar</th>
                            <th class="px-3 py-2 text-left font-semibold">Periode</th>
                            <th class="px-3 py-2 text-left font-semibold">Status</th>
                            <th class="px-3 py-2 text-left font-semibold">Pembayaran</th>
                            <th class="px-3 py-2 text-left font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($inHouse as $res)
                            @php
                                $status = $res->status_reservation ?? 'checked_in';
                                $pay    = $res->payment_status ?? 'unpaid';
                            @endphp
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-3 py-2 align-top">
                                    <div class="font-semibold text-slate-800 text-[13px]">
                                        {{ $res->reservation_code }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        Check-in:
                                        {{ \Carbon\Carbon::parse($res->check_in_date)->format('d-m-Y') }}
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <div class="text-[13px] text-slate-800">
                                        {{ $res->guest->full_name ?? '-' }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $res->guest->email ?? '' }}
                                        @if ($res->guest?->phone)
                                            <br>{{ $res->guest->phone }}
                                        @endif
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <div class="text-[13px] text-slate-800">
                                        {{ $res->roomType->name ?? '-' }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $res->room_quantity ?? 1 }} kamar
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <div class="text-[13px] text-slate-800">
                                        {{ \Carbon\Carbon::parse($res->check_in_date)->format('d-m-Y') }}
                                        &rarr;
                                        {{ \Carbon\Carbon::parse($res->check_out_date)->format('d-m-Y') }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $res->nights }} malam
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $statusBadgeClass($status) }}">
                                        {{ $statusOptions[$status] ?? ucfirst($status) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $paymentBadgeClass($pay) }}">
                                        {{ $paymentStatusOptions[$pay] ?? ucfirst($pay) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 align-top space-y-1.5">
                                    <a href="{{ route('admin.reservations.show', ['id' => $res->id, 'from' => 'frontdesk', 'date' => $date->toDateString()]) }}"
                                       class="inline-flex items-center px-2.5 py-1 text-[11px] rounded-md border border-slate-300 bg-white hover:bg-slate-50">
                                        Detail
                                    </a>

                                    @if ($status === 'checked_in')
                                        <form method="POST"
                                              action="{{ route('admin.reservations.updateStatus', $res->id) }}">
                                            @csrf
                                            <input type="hidden" name="status_reservation" value="checked_out">
                                            <input type="hidden" name="from" value="frontdesk">
                                            <input type="hidden" name="date" value="{{ $date->toDateString() }}">
                                            <button type="submit"
                                                    class="inline-flex items-center px-2.5 py-1 text-[11px] rounded-md bg-blue-600 text-white hover:bg-blue-700">
                                                Check-out
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- SECTION: DEPARTURES --}}
    <div class="mb-6 rounded-xl border border-slate-200 bg-white px-4 py-4">
        <h2 class="text-base font-semibold text-slate-800 mb-3">
            Departure hari ini
        </h2>

        @if ($departures->isEmpty())
            <p class="text-xs text-slate-500">
                Tidak ada tamu departure untuk tanggal ini.
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-xs">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-3 py-2 text-left font-semibold">Kode / Waktu</th>
                            <th class="px-3 py-2 text-left font-semibold">Tamu</th>
                            <th class="px-3 py-2 text-left font-semibold">Kamar</th>
                            <th class="px-3 py-2 text-left font-semibold">Check-out</th>
                            <th class="px-3 py-2 text-left font-semibold">Status</th>
                            <th class="px-3 py-2 text-left font-semibold">Pembayaran</th>
                            <th class="px-3 py-2 text-left font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($departures as $res)
                            @php
                                $status = $res->status_reservation ?? 'checked_in';
                                $pay    = $res->payment_status ?? 'unpaid';
                            @endphp
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-3 py-2 align-top">
                                    <div class="font-semibold text-slate-800 text-[13px]">
                                        {{ $res->reservation_code }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        Check-in:
                                        {{ \Carbon\Carbon::parse($res->check_in_date)->format('d-m-Y') }}
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <div class="text-[13px] text-slate-800">
                                        {{ $res->guest->full_name ?? '-' }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $res->guest->email ?? '' }}
                                        @if ($res->guest?->phone)
                                            <br>{{ $res->guest->phone }}
                                        @endif
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <div class="text-[13px] text-slate-800">
                                        {{ $res->roomType->name ?? '-' }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $res->room_quantity ?? 1 }} kamar
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <div class="text-[13px] text-slate-800">
                                        {{ \Carbon\Carbon::parse($res->check_out_date)->format('d-m-Y') }}
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $statusBadgeClass($status) }}">
                                        {{ $statusOptions[$status] ?? ucfirst($status) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $paymentBadgeClass($pay) }}">
                                        {{ $paymentStatusOptions[$pay] ?? ucfirst($pay) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 align-top space-y-1.5">
                                    <a href="{{ route('admin.reservations.show', ['id' => $res->id, 'from' => 'frontdesk', 'date' => $date->toDateString()]) }}"
                                       class="inline-flex items-center px-2.5 py-1 text-[11px] rounded-md border border-slate-300 bg-white hover:bg-slate-50">
                                        Detail
                                    </a>

                                    @if ($status === 'checked_in')
                                        <form method="POST"
                                              action="{{ route('admin.reservations.updateStatus', $res->id) }}">
                                            @csrf
                                            <input type="hidden" name="status_reservation" value="checked_out">
                                            <input type="hidden" name="from" value="frontdesk">
                                            <input type="hidden" name="date" value="{{ $date->toDateString() }}">
                                            <button type="submit"
                                                    class="inline-flex items-center px-2.5 py-1 text-[11px] rounded-md bg-blue-600 text-white hover:bg-blue-700">
                                                Check-out
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
