{{-- resources/views/admin/galleries/items/create.blade.php --}}
@extends('admin.layout')

@section('title', 'Tambah Item Galeri: ' . $category->name)

@section('content')
    <div class="mb-4 flex items-center justify-between gap-2">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">
                Tambah Item Galeri
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Tambahkan foto atau video baru untuk kategori:
                <span class="font-semibold">{{ $category->name }}</span>
            </p>
            @if ($category->roomType)
                <p class="text-[11px] text-slate-400 mt-0.5">
                    Terkait tipe kamar:
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-100 text-[11px]">
                        {{ $category->roomType->name }}
                    </span>
                </p>
            @endif
        </div>

        <a href="{{ route('admin.galleries.items.index', $category->id) }}"
           class="inline-flex items-center px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">
            &larr; Kembali ke daftar item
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

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4 max-w-2xl">
        <form method="POST"
              action="{{ route('admin.galleries.items.store', $category->id) }}"
              enctype="multipart/form-data"
              class="space-y-4 text-sm">
            @csrf

            {{-- Tipe item --}}
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">
                    Tipe item <span class="text-red-500">*</span>
                </label>
                <select name="type"
                        required
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                    <option value="image" {{ old('type') === 'image' ? 'selected' : '' }}>Image</option>
                    <option value="video" {{ old('type') === 'video' ? 'selected' : '' }}>Video (YouTube)</option>
                </select>
                <p class="mt-1 text-[11px] text-slate-500">
                    Pilih <span class="font-semibold">Image</span> untuk foto yang diupload, atau
                    <span class="font-semibold">Video</span> untuk embed video YouTube.
                </p>
            </div>

            {{-- Judul & caption --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Judul (opsional)
                    </label>
                    <input type="text"
                           name="title"
                           value="{{ old('title') }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                    <p class="mt-1 text-[11px] text-slate-500">
                        Contoh: "Superior Room - View Malam", "Lobby - Area Duduk".
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Terkait tipe kamar (opsional)
                    </label>
                    <select name="room_type_id"
                            class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                        <option value="">-- Tidak terkait --</option>
                        @foreach ($roomTypes as $rt)
                            <option value="{{ $rt->id }}" {{ old('room_type_id') == $rt->id ? 'selected' : '' }}>
                                {{ $rt->name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-[11px] text-slate-500">
                        Bisa beda dengan tipe kamar kategori, misalnya kategori umum tapi foto ini khusus satu tipe kamar.
                    </p>
                </div>
            </div>

            {{-- Caption --}}
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">
                    Caption (opsional)
                </label>
                <textarea name="caption"
                          rows="3"
                          class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">{{ old('caption') }}</textarea>
                <p class="mt-1 text-[11px] text-slate-500">
                    Teks singkat yang menjelaskan foto/video (boleh dikosongkan).
                </p>
            </div>

            {{-- Urutan + featured + aktif --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Urutan tampilan
                    </label>
                    <input type="number"
                           name="display_order"
                           value="{{ old('display_order', 0) }}"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                    <p class="mt-1 text-[11px] text-slate-500">
                        Angka lebih kecil tampil lebih dulu.
                    </p>
                </div>

                <div class="flex items-center md:items-start pt-5">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                        <input type="checkbox"
                               name="is_featured"
                               value="1"
                               class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                               {{ old('is_featured') ? 'checked' : '' }}>
                        <span>Featured</span>
                    </label>
                </div>

                <div class="flex items-center md:items-start pt-5">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                               {{ old('is_active', 1) ? 'checked' : '' }}>
                        <span>Aktif</span>
                    </label>
                </div>
            </div>

            {{-- Bagian IMAGE --}}
            <div class="border-t border-slate-200 pt-3 mt-2">
                <h2 class="text-xs font-semibold text-slate-800 mb-1">
                    Image
                </h2>
                <p class="text-[11px] text-slate-500 mb-2">
                    Gunakan jika <span class="font-semibold">Tipe item = Image</span>. Upload satu file gambar.
                </p>
                <input type="file"
                       name="image_file"
                       accept="image/*"
                       class="block w-full text-xs text-slate-600 file:text-xs file:px-3 file:py-1.5 file:border-0 file:rounded-md file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
            </div>

            {{-- Bagian VIDEO --}}
            <div class="border-t border-slate-200 pt-3 mt-2">
                <h2 class="text-xs font-semibold text-slate-800 mb-1">
                    Video (YouTube)
                </h2>
                <p class="text-[11px] text-slate-500 mb-2">
                    Gunakan jika <span class="font-semibold">Tipe item = Video</span>. Masukkan URL YouTube, misalnya:
                    <span class="font-mono text-[10px]">https://www.youtube.com/watch?v=abc123</span>
                </p>
                <input type="text"
                       name="video_url"
                       value="{{ old('video_url') }}"
                       placeholder="https://www.youtube.com/watch?v=..."
                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
            </div>

            {{-- Tombol --}}
            <div class="pt-2 flex items-center gap-2">
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                    Simpan Item
                </button>
                <a href="{{ route('admin.galleries.items.index', $category->id) }}"
                   class="inline-flex items-center px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
