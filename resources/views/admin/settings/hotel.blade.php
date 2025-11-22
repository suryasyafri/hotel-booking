{{-- resources/views/admin/settings/hotel.blade.php --}}
@extends('admin.layout')

@section('title', 'Pengaturan Hotel')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-800">Pengaturan Hotel</h1>
            <p class="text-xs text-slate-500 mt-1">
                Informasi umum, pajak, dan tampilan (logo & favicon).
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.hotel.update') }}" enctype="multipart/form-data"
          class="space-y-4">
        @csrf

        {{-- Info umum --}}
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-4 space-y-3">
            <h2 class="text-base font-semibold text-slate-800">
                Informasi Umum Hotel
            </h2>

            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">
                    Nama Hotel <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="hotel_name"
                       value="{{ old('hotel_name', $settings['hotel_name']) }}"
                       required
                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">
                    Alamat
                </label>
                <textarea name="hotel_address"
                          rows="3"
                          class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring focus:ring-blue-200">{{ old('hotel_address', $settings['hotel_address']) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Telepon
                    </label>
                    <input type="text"
                           name="hotel_phone"
                           value="{{ old('hotel_phone', $settings['hotel_phone']) }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring focus:ring-blue-200">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Email Reservasi
                    </label>
                    <input type="email"
                           name="hotel_email_reservation"
                           value="{{ old('hotel_email_reservation', $settings['hotel_email_reservation']) }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring focus:ring-blue-200">
                    <p class="mt-1 text-[11px] text-slate-500">
                        Ditampilkan di bukti reservasi / informasi tamu.
                    </p>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">
                    Email Notifikasi Internal
                </label>
                <input type="email"
                       name="hotel_email_notification"
                       value="{{ old('hotel_email_notification', $settings['hotel_email_notification']) }}"
                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring focus:ring-blue-200">
                <p class="mt-1 text-[11px] text-slate-500">
                    Jika diisi, setiap reservasi baru akan mengirim email ke alamat ini.
                </p>
            </div>
        </div>

        {{-- Pajak & service --}}
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-4 space-y-3">
            <h2 class="text-base font-semibold text-slate-800">
                Pajak & Service
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        VAT / Pajak (%)
                    </label>
                    <input type="number"
                           step="0.01"
                           min="0"
                           max="100"
                           name="tax_percent"
                           value="{{ old('tax_percent', $settings['tax_percent']) }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring focus:ring-blue-200">
                    <p class="mt-1 text-[11px] text-slate-500">
                        Contoh: 11 untuk 11%.
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Service Charge (%)
                    </label>
                    <input type="number"
                           step="0.01"
                           min="0"
                           max="100"
                           name="service_charge_percent"
                           value="{{ old('service_charge_percent', $settings['service_charge_percent']) }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring focus:ring-blue-200">
                    <p class="mt-1 text-[11px] text-slate-500">
                        Contoh: 10 untuk 10%.
                    </p>
                </div>
            </div>

            <p class="mt-1 text-[11px] text-slate-500">
                Tarif paket kamar yang diinput resepsionis dianggap sebagai harga nett (sudah termasuk pajak & service).
                Sistem akan menghitung base price dari nilai ini.
            </p>
        </div>

        {{-- Logo & favicon --}}
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-4 space-y-3">
            <h2 class="text-base font-semibold text-slate-800">
                Logo & Favicon
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Logo Hotel
                    </label>
                    <input type="file"
                           name="hotel_logo"
                           accept="image/*"
                           class="block w-full text-xs text-slate-700">
                    @if (!empty($settings['hotel_logo_path']))
                        <img src="{{ asset('storage/' . $settings['hotel_logo_path']) }}"
                             alt="Logo Hotel"
                             class="mt-2 h-14 object-contain">
                    @endif
                    <p class="mt-1 text-[11px] text-slate-500">
                        Disarankan PNG transparan. Maksimal 2MB.
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Favicon
                    </label>
                    <input type="file"
                           name="hotel_favicon"
                           accept="image/*"
                           class="block w-full text-xs text-slate-700">
                    @if (!empty($settings['hotel_favicon_path']))
                        <img src="{{ asset('storage/' . $settings['hotel_favicon_path']) }}"
                             alt="Favicon Hotel"
                             class="mt-2 h-8 w-8 object-contain">
                    @endif
                    <p class="mt-1 text-[11px] text-slate-500">
                        Ikon kecil untuk browser. Maksimal 1MB.
                    </p>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-md bg-blue-600 text-white hover:bg-blue-700">
                Simpan Pengaturan
            </button>
        </div>
    </form>
@endsection
