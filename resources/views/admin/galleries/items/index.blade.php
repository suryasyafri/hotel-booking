{{-- resources/views/admin/galleries/items/index.blade.php --}}
@extends('admin.layout')

@section('title', 'Item Galeri: ' . $category->name)

@section('content')
    <div class="mb-4 flex items-center justify-between gap-2">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">
                Item Galeri: {{ $category->name }}
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Kelola foto dan video untuk kategori ini. Item yang aktif akan tampil di halaman galeri tamu.
            </p>
            @if ($category->roomType)
                <p class="text-[11px] text-slate-400 mt-0.5">
                    Terkait tipe kamar:
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-100 text-[11px]">
                        {{ $category->roomType->name }}
                    </span>
                </p>
            @else
                <p class="text-[11px] text-slate-400 mt-0.5">
                    Kategori umum / fasilitas (tidak dikaitkan ke tipe kamar tertentu).
                </p>
            @endif
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.galleries.index') }}"
               class="inline-flex items-center px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">
                &larr; Kembali ke kategori
            </a>

            <a href="{{ route('admin.galleries.items.create', $category->id) }}"
               class="inline-flex items-center px-3 py-2 rounded-lg bg-blue-600 text-white text-xs font-medium hover:bg-blue-700">
                + Tambah Item
            </a>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-3 py-2 text-left font-semibold text-slate-700 w-16">Urut</th>
                    <th class="px-3 py-2 text-left font-semibold text-slate-700 w-20">Tipe</th>
                    <th class="px-3 py-2 text-left font-semibold text-slate-700">Judul</th>
                    <th class="px-3 py-2 text-left font-semibold text-slate-700 w-56">Preview</th>
                    <th class="px-3 py-2 text-center font-semibold text-slate-700 w-20">Featured</th>
                    <th class="px-3 py-2 text-center font-semibold text-slate-700 w-20">Aktif</th>
                    <th class="px-3 py-2 text-right font-semibold text-slate-700 w-32">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="border-b border-slate-100 hover:bg-slate-50/70">
                        {{-- Urutan --}}
                        <td class="px-3 py-2 align-top text-center text-[11px] text-slate-700">
                            {{ $item->display_order }}
                        </td>

                        {{-- Tipe --}}
                        <td class="px-3 py-2 align-top">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full border text-[11px]
                                         {{ $item->isImage() ? 'bg-emerald-50 border-emerald-100 text-emerald-700'
                                                             : 'bg-indigo-50 border-indigo-100 text-indigo-700' }}">
                                {{ strtoupper($item->type) }}
                            </span>
                        </td>

                        {{-- Judul --}}
                        <td class="px-3 py-2 align-top">
                            <div class="text-xs font-semibold text-slate-900">
                                {{ $item->title ?? '(Tanpa judul)' }}
                            </div>
                            @if ($item->description)
                                <div class="mt-0.5 text-[11px] text-slate-500 line-clamp-2">
                                    {{ $item->description }}
                                </div>
                            @endif
                        </td>

                        {{-- Preview --}}
                        <td class="px-3 py-2 align-top">
                            @if ($item->isImage() && $item->image_path)
                                <div class="border border-slate-200 rounded-md overflow-hidden inline-block bg-slate-50">
                                    <img src="{{ asset('storage/' . $item->image_path) }}"
                                         alt="{{ $item->title }}"
                                         class="h-24 w-auto object-cover">
                                </div>
                            @elseif ($item->isVideo() && $item->video_url)
                                <a href="{{ $item->video_url }}"
                                   target="_blank"
                                   class="inline-flex items-center px-2 py-1 rounded-md border border-slate-300 bg-white text-[11px] text-slate-700 hover:bg-slate-50">
                                    Lihat Video
                                </a>
                            @else
                                <span class="text-[11px] text-slate-400 italic">
                                    (Tidak ada media)
                                </span>
                            @endif
                        </td>

                        {{-- Featured --}}
                        <td class="px-3 py-2 align-top text-center">
                            @if ($item->is_featured)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-amber-50 border border-amber-100 text-amber-700 text-[11px]">
                                    Ya
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 border border-slate-200 text-slate-500 text-[11px]">
                                    Tidak
                                </span>
                            @endif
                        </td>

                        {{-- Aktif --}}
                        <td class="px-3 py-2 align-top text-center">
                            @if ($item->is_active)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-100 text-emerald-700 text-[11px]">
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 border border-slate-200 text-slate-500 text-[11px]">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        {{-- Aksi --}}
                        <td class="px-3 py-2 align-top text-right">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('admin.galleries.items.edit', [$category->id, $item->id]) }}"
                                   class="px-2 py-1 rounded-md border border-slate-300 bg-white text-[11px] text-slate-700 hover:bg-slate-50">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.galleries.items.destroy', [$category->id, $item->id]) }}"
                                      onsubmit="return confirm('Hapus item ini?');">
                                    @csrf
                                    <button type="submit"
                                            class="px-2 py-1 rounded-md border border-red-200 bg-red-50 text-[11px] text-red-700 hover:bg-red-100">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-3 py-4 text-center text-xs text-slate-500">
                            Belum ada item galeri untuk kategori ini.
                            Klik
                            <a href="{{ route('admin.galleries.items.create', $category->id) }}"
                               class="text-blue-600 hover:underline">
                                tambah item
                            </a>
                            untuk mulai menambahkan foto atau video.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
