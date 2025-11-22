{{-- resources/views/admin/room_types/edit.blade.php --}}
@extends('admin.layout')

@section('title', 'Edit Tipe Kamar')

@section('content')
    <div class="mb-4 flex items-center justify-between gap-2">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">
                Edit Tipe Kamar
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Perbarui informasi tipe kamar: nama, kapasitas, ukuran, bed type, dan status.
            </p>
        </div>

        <a href="{{ route('admin.room_types.index') }}"
           class="inline-flex items-center px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">
            &larr; Kembali ke daftar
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

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4 max-w-2xl">
        <form method="POST" action="{{ route('admin.room_types.update', $roomType->id) }}" class="space-y-4 text-sm">
            @csrf

            {{-- Nama --}}
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">
                    Nama tipe kamar <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $roomType->name) }}"
                       required
                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">
                    Deskripsi (opsional)
                </label>
                <textarea name="description"
                          rows="3"
                          class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                 focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">{{ old('description', $roomType->description) }}</textarea>
            </div>

            {{-- Kapasitas & ukuran --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Max Guest <span class="text-red-500">*</span>
                    </label>
                    <input type="number"
                           name="max_guest"
                           value="{{ old('max_guest', $roomType->max_guest) }}"
                           min="1"
                           required
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Ukuran (misal: 24 sqm)
                    </label>
                    <input type="text"
                           name="size"
                           value="{{ old('size', $roomType->size) }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                </div>
            </div>

            {{-- Bed type --}}
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">
                    Bed Type (misal: 1 Double / 2 Twin)
                </label>
                <input type="text"
                       name="bed_type"
                       value="{{ old('bed_type', $roomType->bed_type) }}"
                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
            </div>

            {{-- Base price & image url --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Base Price (opsional, info saja)
                    </label>
                    <input type="number"
                           step="0.01"
                           name="base_price"
                           value="{{ old('base_price', $roomType->base_price) }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                    <p class="mt-1 text-[11px] text-slate-500">
                        Hanya referensi, harga jual nett diatur di menu paket.
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        URL gambar utama (opsional)
                    </label>
                    <input type="text"
                           name="image_url"
                           value="{{ old('image_url', $roomType->image_url) }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                </div>
            </div>

            {{-- Checkbox --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div class="flex items-center md:items-start pt-2">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                        <input type="checkbox"
                               name="allow_bed_preference"
                               value="1"
                               class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                               {{ old('allow_bed_preference', $roomType->allow_bed_preference) ? 'checked' : '' }}>
                        <span>Allow bed preference (single / twin)</span>
                    </label>
                </div>

                <div class="flex items-center md:items-start pt-2">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                               {{ old('is_active', $roomType->is_active) ? 'checked' : '' }}>
                        <span>Tipe kamar aktif</span>
                    </label>
                </div>
            </div>

            <div class="pt-2 flex items-center gap-2">
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.room_types.index') }}"
                   class="inline-flex items-center px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
