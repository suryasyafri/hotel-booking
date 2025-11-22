{{-- resources/views/admin/galleries/edit.blade.php --}}
@extends('admin.layout')

@section('title', 'Edit Kategori Galeri')

@section('content')
    <div class="mb-4 flex items-center justify-between gap-2">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">
                Edit Kategori Galeri
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Ubah informasi kategori galeri: nama, deskripsi, keterkaitan dengan tipe kamar, dan status aktif.
            </p>
            <p class="text-[11px] text-slate-400 mt-0.5">
                Kategori: <span class="font-mono">{{ $category->name }}</span>
            </p>
        </div>

        <a href="{{ route('admin.galleries.index') }}"
           class="inline-flex items-center px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">
            &larr; Kembali ke daftar kategori
        </a>
    </div>

    {{-- Error validasi --}}
    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 text-red-700 text-xs px-3 py-2">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4 max-w-xl">
        <form method="POST" action="{{ route('admin.galleries.update', $category->id) }}" class="space-y-4 text-sm">
            @csrf

            {{-- Nama kategori --}}
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">
                    Nama kategori <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $category->name) }}"
                       required
                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                <p class="mt-1 text-[11px] text-slate-500">
                    Contoh: "Superior Room", "Lobby", "Restaurant", "Meeting Room", dsb.
                </p>
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">
                    Deskripsi (opsional)
                </label>
                <textarea name="description"
                          rows="3"
                          class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">{{ old('description', $category->description) }}</textarea>
                <p class="mt-1 text-[11px] text-slate-500">
                    Deskripsi singkat untuk admin agar mudah membedakan kategori.
                </p>
            </div>

            {{-- Hubungkan dengan tipe kamar --}}
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">
                    Hubungkan dengan tipe kamar (opsional)
                </label>
                <select name="room_type_id"
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                    <option value="">-- Tidak terkait tipe kamar --</option>
                    @foreach ($roomTypes as $rt)
                        <option value="{{ $rt->id }}"
                            {{ old('room_type_id', $category->room_type_id) == $rt->id ? 'selected' : '' }}>
                            {{ $rt->name }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-[11px] text-slate-500">
                    Pilih tipe kamar jika kategori ini khusus untuk foto/video kamar tertentu.
                    Jika untuk area umum (lobby, restoran, kolam renang), biarkan kosong.
                </p>
            </div>

            {{-- Urutan + status --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                {{-- Urutan tampilan --}}
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Urutan tampilan
                    </label>
                    <input type="number"
                           name="display_order"
                           value="{{ old('display_order', $category->display_order) }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                    <p class="mt-1 text-[11px] text-slate-500">
                        Angka lebih kecil akan muncul lebih dahulu di daftar galeri.
                    </p>
                </div>

                {{-- Aktif / tidak --}}
                <div class="flex items-center md:items-start pt-5 md:pt-6">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                               {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                        <span>Aktifkan kategori ini</span>
                    </label>
                </div>
            </div>

            {{-- Tombol --}}
            <div class="pt-2 flex items-center gap-2">
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.galleries.index') }}"
                   class="inline-flex items-center px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
