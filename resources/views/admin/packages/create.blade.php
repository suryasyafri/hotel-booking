{{-- resources/views/admin/packages/create.blade.php --}}
@extends('admin.layout')

@section('title', 'Tambah Paket Kamar')

@section('content')
    <div class="mb-4 flex items-center justify-between gap-2">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">
                Tambah Paket Kamar
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Buat paket harga baru dan hubungkan dengan tipe kamar yang tersedia.
            </p>
        </div>

        <a href="{{ route('admin.packages.index') }}"
           class="inline-flex items-center px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">
            &larr; Kembali ke daftar paket
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 text-red-700 text-xs px-3 py-2">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4 max-w-3xl">
        <form method="POST"
              action="{{ route('admin.packages.store') }}"
              class="space-y-4 text-sm">
            @csrf

            {{-- Tipe kamar + nama/promo --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Tipe Kamar <span class="text-red-500">*</span>
                    </label>
                    <select name="room_type_id"
                            class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500"
                            required>
                        <option value="">-- Pilih Tipe Kamar --</option>
                        @foreach ($roomTypes as $rt)
                            <option value="{{ $rt->id }}" @selected(old('room_type_id') == $rt->id)>
                                {{ $rt->name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-[11px] text-slate-500">
                        Paket ini akan terkait dengan tipe kamar yang dipilih.
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Nama Paket <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                    <p class="mt-1 text-[11px] text-slate-500">
                        Contoh: <span class="italic">Room Only</span>, <span class="italic">Room + Breakfast</span>, dll.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Promo label (opsional)
                    </label>
                    <input type="text"
                           name="promo_label"
                           value="{{ old('promo_label') }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500"
                           placeholder="Misal: Promo November, Weekday Deal">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Deskripsi (opsional)
                    </label>
                    <textarea name="description"
                              rows="3"
                              class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                     focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500"
                              placeholder="Keterangan tambahan paket, misal benefit, ketentuan anak, dll.">{{ old('description') }}</textarea>
                </div>
            </div>

            {{-- Breakfast + harga --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Sarapan
                    </label>
                    <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                        <input type="checkbox"
                            name="includes_breakfast"
                            value="1"
                            class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                            {{ old('includes_breakfast') ? 'checked' : '' }}>
                        <span>Termasuk sarapan</span>
                    </label>
                    <p class="mt-1 text-[11px] text-slate-500">
                        Centang jika paket ini sudah termasuk sarapan.
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Publish Price (total / malam) <span class="text-red-500">*</span>
                    </label>
                    <input type="number"
                        step="0.01"
                        name="publish_price_total"
                        value="{{ old('publish_price_total') }}"
                        required
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                    <p class="mt-1 text-[11px] text-slate-500">
                        Harga publish / rack rate (biasanya lebih tinggi, bisa untuk banding diskon).
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Selling Price (nett / malam) <span class="text-red-500">*</span>
                    </label>
                    <input type="number"
                        step="0.01"
                        name="selling_price_total"
                        value="{{ old('selling_price_total') }}"
                        required
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                    <p class="mt-1 text-[11px] text-slate-500">
                        Harga nett yang dipakai hitung total tamu (setelah pajak & service).
                    </p>
                </div>
            </div>


            {{-- Min/max nights --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Minimal malam (opsional)
                    </label>
                    <input type="number"
                           name="min_nights"
                           value="{{ old('min_nights') }}"
                           min="1"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500"
                           placeholder="Kosongkan jika tidak ada batasan">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Maksimal malam (opsional)
                    </label>
                    <input type="number"
                           name="max_nights"
                           value="{{ old('max_nights') }}"
                           min="1"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500"
                           placeholder="Kosongkan jika tidak ada batasan">
                </div>
            </div>

            {{-- Masa berlaku --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Berlaku dari (opsional)
                    </label>
                    <input type="date"
                           name="valid_from"
                           value="{{ old('valid_from') }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Berlaku sampai (opsional)
                    </label>
                    <input type="date"
                           name="valid_until"
                           value="{{ old('valid_until') }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                    <p class="mt-1 text-[11px] text-slate-500">
                        Jika dikosongkan, paket dianggap berlaku terus sampai dinonaktifkan.
                    </p>
                </div>
            </div>

            {{-- Status aktif --}}
            <div class="flex items-center pt-2">
                <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                           {{ old('is_active', 1) ? 'checked' : '' }}>
                    <span>Paket aktif</span>
                </label>
            </div>

            <div class="pt-3 flex items-center gap-2">
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                    Simpan Paket
                </button>
                <a href="{{ route('admin.packages.index') }}"
                   class="inline-flex items-center px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
