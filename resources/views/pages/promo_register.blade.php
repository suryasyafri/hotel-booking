@extends('layouts.app')

@section('title', 'Daftar Promo')

@section('content')
    <div class="max-w-xl mx-auto space-y-6">
        {{-- HEADER --}}
        <section class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900 mb-2">
                Daftar Promo & Penawaran Spesial
            </h1>
            <p class="text-sm text-slate-600">
                Masukkan data Anda untuk menerima informasi promo kamar, diskon khusus, dan penawaran menarik
                lainnya dari kami. Anda bisa berhenti berlangganan kapan saja.
            </p>
        </section>

        {{-- ALERT SUCCESS --}}
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-xs px-3 py-2">
                {{ session('success') }}
            </div>
        @endif

        {{-- FORM --}}
        <section class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-7">
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 text-red-700 text-xs px-3 py-2">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('promo.register.submit') }}" class="space-y-4 text-sm">
                @csrf

                {{-- Nama --}}
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="full_name"
                           value="{{ old('full_name') }}"
                           required
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                </div>

                {{-- Phone --}}
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        No. Handphone / WhatsApp (opsional)
                    </label>
                    <input type="text"
                           name="phone"
                           value="{{ old('phone') }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500"
                           placeholder="Contoh: 08xxxxxxxxxx">
                </div>

                {{-- Channel pilihan --}}
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Cara menerima informasi promo <span class="text-red-500">*</span>
                    </label>
                    <select name="preferred_channel"
                            class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                        <option value="email" {{ old('preferred_channel') === 'email' ? 'selected' : '' }}>
                            Email
                        </option>
                        <option value="whatsapp" {{ old('preferred_channel') === 'whatsapp' ? 'selected' : '' }}>
                            WhatsApp
                        </option>
                        <option value="both" {{ old('preferred_channel') === 'both' ? 'selected' : '' }}>
                            Email & WhatsApp
                        </option>
                    </select>
                </div>

                {{-- Consent --}}
                <div class="pt-1">
                    <label class="inline-flex items-start gap-2 text-xs text-slate-700">
                        <input type="checkbox"
                               name="accepts_promo"
                               value="1"
                               class="mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                               {{ old('accepts_promo', 1) ? 'checked' : '' }}>
                        <span>
                            Saya bersedia menerima informasi promo, diskon, dan penawaran khusus dari hotel ini
                            melalui channel yang saya pilih. Saya dapat berhenti berlangganan kapan saja.
                        </span>
                    </label>
                </div>

                {{-- Tombol --}}
                <div class="pt-3 flex items-center gap-3">
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                        Daftar Sekarang
                    </button>
                    <p class="text-[11px] text-slate-500">
                        Data Anda hanya digunakan untuk keperluan pengiriman promo dari hotel ini.
                    </p>
                </div>
            </form>
        </section>
    </div>
@endsection
