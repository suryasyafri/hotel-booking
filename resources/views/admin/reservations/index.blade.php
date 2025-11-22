{{-- resources/views/admin/reservations/index.blade.php --}}
@extends('admin.layout')

@section('title', 'Daftar Reservasi')

@section('content')
    @php
        // Dari controller sudah dikirim $statusOptions dan $paymentStatusOptions,
        // tapi kalau belum ada, kita fallback
        $statusOptions = $statusOptions ?? [
            'pending'     => 'Pending',
            'confirmed'   => 'Confirmed',
            'checked_in'  => 'Checked In',
            'checked_out' => 'Checked Out',
            'canceled'    => 'Canceled',
            'no_show'     => 'No Show',
        ];

        $paymentStatusOptions = $paymentStatusOptions ?? [
            'unpaid'   => 'Unpaid',
            'pending'  => 'Pending',
            'paid'     => 'Paid',
            'failed'   => 'Failed',
            'refunded' => 'Refunded',
        ];

        $statusBadgeClass = function (string $status): string {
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

        $paymentBadgeClass = function (string $pay): string {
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

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-800">
                Daftar Reservasi
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Kelola semua reservasi dari website maupun input manual.
            </p>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="mb-4 rounded-xl border border-slate-200 bg-white px-4 py-3">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end text-xs">
            {{-- Status reservasi --}}
            <div>
                <label class="block text-[11px] font-medium text-slate-700 mb-1">
                    Status Reservasi
                </label>
                <select name="status"
                        class="w-full rounded-md border border-slate-300 px-2 py-1.5 text-xs focus:outline-none focus:ring focus:ring-blue-200">
                    <option value="">Semua</option>
                    @foreach ($statusOptions as $key => $label)
                        <option value="{{ $key }}" @selected(request('status') === $key)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Status pembayaran --}}
            <div>
                <label class="block text-[11px] font-medium text-slate-700 mb-1">
                    Status Pembayaran
                </label>
                <select name="payment_status"
                        class="w-full rounded-md border border-slate-300 px-2 py-1.5 text-xs focus:outline-none focus:ring focus:ring-blue-200">
                    <option value="">Semua</option>
                    @foreach ($paymentStatusOptions as $key => $label)
                        <option value="{{ $key }}" @selected(request('payment_status') === $key)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Check-in dari --}}
            <div>
                <label class="block text-[11px] font-medium text-slate-700 mb-1">
                    Check-in dari
                </label>
                <input type="date"
                       name="check_in_from"
                       value="{{ request('check_in_from') }}"
                       class="w-full rounded-md border border-slate-300 px-2 py-1.5 text-xs focus:outline-none focus:ring focus:ring-blue-200">
            </div>

            {{-- Check-in sampai --}}
            <div>
                <label class="block text-[11px] font-medium text-slate-700 mb-1">
                    Check-in sampai
                </label>
                <input type="date"
                       name="check_in_to"
                       value="{{ request('check_in_to') }}"
                       class="w-full rounded-md border border-slate-300 px-2 py-1.5 text-xs focus:outline-none focus:ring focus:ring-blue-200">
            </div>

            {{-- Search text --}}
            <div>
                <label class="block text-[11px] font-medium text-slate-700 mb-1">
                    Cari (kode / nama / email)
                </label>
                <input type="text"
                       name="q"
                       placeholder="Contoh: HB-ABCD12 atau nama tamu"
                       value="{{ request('q') }}"
                       class="w-full rounded-md border border-slate-300 px-2 py-1.5 text-xs focus:outline-none focus:ring focus:ring-blue-200">
            </div>

            <div class="md:col-span-5 flex items-center gap-2 mt-1">
                <button type="submit"
                        class="inline-flex items-center px-3 py-1.5 rounded-md bg-blue-600 text-white text-xs font-medium hover:bg-blue-700">
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.reservations.index') }}"
                   class="inline-flex items-center px-3 py-1.5 rounded-md border border-slate-300 bg-white text-xs font-medium hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- TABEL RESERVASI --}}
    <div class="rounded-xl border border-slate-200 bg-white px-4 py-4">
        @if ($reservations->isEmpty())
            <p class="text-xs text-slate-500">
                Tidak ada reservasi yang cocok dengan filter.
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-xs">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-3 py-2 text-left font-semibold">Kode / Tanggal</th>
                            <th class="px-3 py-2 text-left font-semibold">Tamu</th>
                            <th class="px-3 py-2 text-left font-semibold">Kamar</th>
                            <th class="px-3 py-2 text-left font-semibold">Periode</th>
                            <th class="px-3 py-2 text-left font-semibold">Status</th>
                            <th class="px-3 py-2 text-left font-semibold">Pembayaran</th>
                            <th class="px-3 py-2 text-right font-semibold">Total</th>
                            <th class="px-3 py-2 text-left font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($reservations as $res)
                            @php
                                $status = $res->status_reservation ?? 'pending';
                                $pay    = $res->payment_status ?? 'unpaid';
                            @endphp
                            <tr class="hover:bg-slate-50/80">
                                {{-- Kode + tanggal --}}
                                <td class="px-3 py-2 align-top">
                                    <div class="font-semibold text-slate-800 text-[13px]">
                                        {{ $res->reservation_code }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        Dibuat: {{ $res->created_at?->format('d-m-Y H:i') }}
                                    </div>
                                </td>

                                {{-- Tamu --}}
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

                                {{-- Kamar --}}
                                <td class="px-3 py-2 align-top">
                                    <div class="text-[13px] text-slate-800">
                                        {{ $res->roomType->name ?? '-' }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $res->room_quantity ?? 1 }} kamar,
                                        {{ $res->adult_count }} dewasa,
                                        {{ $res->child_count }} anak
                                    </div>
                                </td>

                                {{-- Periode --}}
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

                                {{-- Status reservasi --}}
                                <td class="px-3 py-2 align-top">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $statusBadgeClass($status) }}">
                                        {{ $statusOptions[$status] ?? ucfirst($status) }}
                                    </span>
                                </td>

                                {{-- Status pembayaran --}}
                                <td class="px-3 py-2 align-top">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $paymentBadgeClass($pay) }}">
                                        {{ $paymentStatusOptions[$pay] ?? ucfirst($pay) }}
                                    </span>
                                </td>

                                {{-- Total --}}
                                <td class="px-3 py-2 align-top text-right">
                                    <div class="text-[13px] font-semibold text-slate-900">
                                        Rp {{ number_format($res->final_price ?? 0, 0, ',', '.') }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        @if ($res->payment_method)
                                            {{ ucfirst(str_replace('_', ' ', $res->payment_method)) }}
                                        @endif
                                    </div>
                                </td>

                                {{-- Aksi --}}
                                <td class="px-3 py-2 align-top">
                                    <a href="{{ route('admin.reservations.show', $res->id) }}"
                                       class="inline-flex items-center px-2.5 py-1 text-[11px] rounded-md border border-slate-300 bg-white hover:bg-slate-50">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $reservations->links() }}
            </div>
        @endif
    </div>
@endsection
