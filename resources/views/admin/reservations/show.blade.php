{{-- resources/views/admin/reservations/show.blade.php --}}
@extends('admin.layout')

@section('title', 'Detail Reservasi')

@section('content')
    @php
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

        $status = $reservation->status_reservation ?? 'pending';
        $pay    = $reservation->payment_status ?? 'unpaid';

        $statusBadgeClass = function (string $s): string {
            return match ($s) {
                'pending'     => 'bg-yellow-100 text-yellow-800',
                'confirmed'   => 'bg-emerald-100 text-emerald-800',
                'checked_in'  => 'bg-blue-100 text-blue-800',
                'checked_out' => 'bg-slate-200 text-slate-800',
                'canceled'    => 'bg-red-100 text-red-800',
                'no_show'     => 'bg-red-100 text-red-800',
                default       => 'bg-slate-100 text-slate-800',
            };
        };

        $paymentBadgeClass = function (string $p): string {
            return match ($p) {
                'unpaid'   => 'bg-red-100 text-red-800',
                'pending'  => 'bg-yellow-100 text-yellow-800',
                'paid'     => 'bg-emerald-100 text-emerald-800',
                'failed'   => 'bg-red-100 text-red-800',
                'refunded' => 'bg-sky-100 text-sky-800',
                default    => 'bg-slate-100 text-slate-800',
            };
        };

        $fromFrontdesk = request('from') === 'frontdesk';
        $frontdeskDate = request('date');
    @endphp

    {{-- HEADER + BUTTON KEMBALI --}}
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-800">
                Detail Reservasi
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Kode: {{ $reservation->reservation_code }}
            </p>
        </div>

        <div class="flex items-center gap-2">
            @if ($fromFrontdesk)
                <a href="{{ route('admin.frontdesk.index', ['date' => $frontdeskDate]) }}"
                   class="inline-flex items-center px-3 py-1.5 text-xs rounded-md border border-slate-300 bg-white hover:bg-slate-50">
                    &larr; Kembali ke Front Desk
                </a>
            @else
                <a href="{{ route('admin.reservations.index') }}"
                   class="inline-flex items-center px-3 py-1.5 text-xs rounded-md border border-slate-300 bg-white hover:bg-slate-50">
                    &larr; Kembali ke Daftar Reservasi
                </a>
            @endif

            @if (route('reservation.pdf', ['code' => $reservation->reservation_code], false))
                <a href="{{ route('reservation.pdf', ['code' => $reservation->reservation_code]) }}"
                   target="_blank"
                   class="inline-flex items-center px-3 py-1.5 text-xs rounded-md border border-blue-600 bg-blue-600 text-white hover:bg-blue-700">
                    Download Bukti Reservasi (PDF)
                </a>
            @endif
        </div>
    </div>

    {{-- INFO ATAS: STATUS + RINGKASAN --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="md:col-span-2 rounded-xl border border-slate-200 bg-white px-4 py-4">
            <div class="flex flex-wrap items-center gap-3 mb-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $statusBadgeClass($status) }}">
                    Status: {{ $statusOptions[$status] ?? ucfirst($status) }}
                </span>

                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $paymentBadgeClass($pay) }}">
                    Pembayaran: {{ $paymentStatusOptions[$pay] ?? ucfirst($pay) }}
                </span>

                <span class="text-[11px] text-slate-400">
                    Dibuat: {{ $reservation->created_at?->format('d-m-Y H:i') }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs text-slate-700 mt-2">
                <div>
                    <p class="font-semibold text-slate-800 text-[13px] mb-1">
                        Data Tamu
                    </p>
                    <p><span class="font-medium">Nama:</span> {{ $reservation->guest->full_name ?? '-' }}</p>
                    @if ($reservation->guest?->email)
                        <p><span class="font-medium">Email:</span> {{ $reservation->guest->email }}</p>
                    @endif
                    @if ($reservation->guest?->phone)
                        <p><span class="font-medium">Telepon:</span> {{ $reservation->guest->phone }}</p>
                    @endif
                    @if ($reservation->guest?->address)
                        <p><span class="font-medium">Alamat:</span> {{ $reservation->guest->address }}</p>
                    @endif
                </div>

                <div>
                    <p class="font-semibold text-slate-800 text-[13px] mb-1">
                        Informasi Menginap
                    </p>
                    <p>
                        <span class="font-medium">Kamar:</span>
                        {{ $reservation->roomType->name ?? '-' }}
                    </p>
                    <p>
                        <span class="font-medium">Jumlah kamar:</span>
                        {{ $reservation->room_quantity ?? 1 }}
                    </p>
                    <p>
                        <span class="font-medium">Periode:</span>
                        {{ \Carbon\Carbon::parse($reservation->check_in_date)->format('d-m-Y') }}
                        &rarr;
                        {{ \Carbon\Carbon::parse($reservation->check_out_date)->format('d-m-Y') }}
                        ({{ $reservation->nights }} malam)
                    </p>
                    <p>
                        <span class="font-medium">Tamu:</span>
                        {{ $reservation->adult_count }} dewasa,
                        {{ $reservation->child_count }} anak
                    </p>
                    <p>
                        <span class="font-medium">Bed preference:</span>
                        {{ $reservation->bed_preference ?? '-' }}
                    </p>
                    @if ($reservation->arrival_time)
                        <p>
                            <span class="font-medium">Perkiraan tiba:</span>
                            {{ $reservation->arrival_time }}
                        </p>
                    @endif
                    @if ($reservation->booking_source)
                        <p>
                            <span class="font-medium">Sumber booking:</span>
                            {{ ucfirst($reservation->booking_source) }}
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- RINGKASAN HARGA + STATUS / PAYMENT FORM --}}
        <div class="space-y-3">
            <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-xs text-slate-700">
                <p class="font-semibold text-slate-800 text-[13px] mb-2">
                    Ringkasan Harga
                </p>

                <p>
                    <span class="font-medium">Publish / malam:</span>
                    Rp {{ number_format($reservation->publish_price_per_night ?? 0, 0, ',', '.') }}
                </p>
                <p>
                    <span class="font-medium">Base / malam:</span>
                    Rp {{ number_format($reservation->base_price_per_night ?? 0, 0, ',', '.') }}
                </p>
                <p>
                    <span class="font-medium">Final nett / malam:</span>
                    Rp {{ number_format($reservation->final_price_per_night ?? 0, 0, ',', '.') }}
                </p>
                <hr class="my-2 border-slate-200">
                <p>
                    <span class="font-medium">Subtotal (sebelum pajak & service):</span><br>
                    Rp {{ number_format($reservation->subtotal ?? 0, 0, ',', '.') }}
                </p>
                <p>
                    <span class="font-medium">Diskon:</span>
                    Rp {{ number_format($reservation->discount_amount ?? 0, 0, ',', '.') }}
                </p>
                <p>
                    <span class="font-medium">Pajak:</span>
                    Rp {{ number_format($reservation->tax_amount ?? 0, 0, ',', '.') }}
                </p>
                <p>
                    <span class="font-medium">Service Charge:</span>
                    Rp {{ number_format($reservation->service_charge_amount ?? 0, 0, ',', '.') }}
                </p>

                <hr class="my-2 border-slate-200">

                <p class="text-[11px] text-slate-500 mb-1">
                    Total akhir (nett) untuk {{ $reservation->room_quantity ?? 1 }} kamar / {{ $reservation->nights }} malam:
                </p>
                <p class="text-lg font-bold text-slate-900">
                    Rp {{ number_format($reservation->final_price ?? 0, 0, ',', '.') }}
                </p>
            </div>

            {{-- FORM STATUS RESERVASI --}}
            <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-xs text-slate-700">
                <p class="font-semibold text-slate-800 text-[13px] mb-2">
                    Ubah Status Reservasi
                </p>

                <form method="POST" action="{{ route('admin.reservations.updateStatus', $reservation->id) }}">
                    @csrf

                    @if ($fromFrontdesk)
                        <input type="hidden" name="from" value="frontdesk">
                        <input type="hidden" name="date" value="{{ $frontdeskDate }}">
                    @endif

                    <div class="mb-2">
                        <select name="status_reservation"
                                class="w-full rounded-md border border-slate-300 px-2 py-1 text-xs focus:outline-none focus:ring focus:ring-blue-200">
                            @foreach ($statusOptions as $key => $label)
                                <option value="{{ $key }}" @selected($key === $status)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-[11px] text-slate-500">
                            Perubahan tertentu (misal dari checked_in ke canceled) akan otomatis menyesuaikan allotment.
                        </p>
                    </div>

                    <button type="submit"
                            class="inline-flex items-center px-3 py-1.5 rounded-md bg-blue-600 text-white text-xs font-medium hover:bg-blue-700">
                        Simpan Status
                    </button>
                </form>
            </div>

            {{-- FORM PAYMENT STATUS --}}
            <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-xs text-slate-700">
                <p class="font-semibold text-slate-800 text-[13px] mb-2">
                    Ubah Status Pembayaran
                </p>

                <form method="POST" action="{{ route('admin.reservations.updatePaymentStatus', $reservation->id) }}">
                    @csrf

                    @if ($fromFrontdesk)
                        <input type="hidden" name="from" value="frontdesk">
                        <input type="hidden" name="date" value="{{ $frontdeskDate }}">
                    @endif

                    <div class="mb-2">
                        <select name="payment_status"
                                class="w-full rounded-md border border-slate-300 px-2 py-1 text-xs focus:outline-none focus:ring focus:ring-blue-200">
                            @foreach ($paymentStatusOptions as $key => $label)
                                <option value="{{ $key }}" @selected($key === $pay)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit"
                            class="inline-flex items-center px-3 py-1.5 rounded-md bg-emerald-600 text-white text-xs font-medium hover:bg-emerald-700">
                        Simpan Status Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- CATATAN TAMU + DATA TEKNIS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-xs text-slate-700">
            <p class="font-semibold text-slate-800 text-[13px] mb-2">
                Catatan Tamu
            </p>

            @if ($reservation->special_request)
                <p class="whitespace-pre-wrap">{{ $reservation->special_request }}</p>
            @else
                <p class="text-slate-400">Tidak ada catatan khusus dari tamu.</p>
            @endif
        </div>

        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-xs text-slate-700">
            <p class="font-semibold text-slate-800 text-[13px] mb-2">
                Data Teknis (Log)
            </p>

            <p><span class="font-medium">Client IP:</span> {{ $reservation->client_ip ?? '-' }}</p>
            <p class="mt-1">
                <span class="font-medium">User Agent:</span><br>
                <span class="text-[11px] text-slate-500">
                    {{ $reservation->user_agent ?? '-' }}
                </span>
            </p>

            <p class="mt-1">
                <span class="font-medium">Dibuat:</span>
                {{ $reservation->created_at?->format('d-m-Y H:i') ?? '-' }}
            </p>
            <p>
                <span class="font-medium">Diperbarui:</span>
                {{ $reservation->updated_at?->format('d-m-Y H:i') ?? '-' }}
            </p>
        </div>
    </div>
@endsection
