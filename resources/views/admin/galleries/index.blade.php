{{-- resources/views/admin/galleries/index.blade.php --}}
@extends('admin.layout')

@section('title', 'Galeri Hotel')

@section('content')
    <div class="mb-4 flex items-center justify-between gap-2">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">
                Galeri Hotel - Kategori
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Kelola kategori galeri (kamar, lobby, meeting room, fasilitas, dll) yang ditampilkan di halaman tamu.
            </p>
        </div>

        <div>
            <a href="{{ route('admin.galleries.create') }}"
               class="inline-flex items-center px-3 py-2 rounded-lg bg-blue-600 text-white text-xs font-medium hover:bg-blue-700">
                + Tambah Kategori
            </a>
        </div>
    </div>

    {{-- Info kecil tentang keterkaitan ke room type --}}
    <div class="mb-4 text-[11px] text-slate-600 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2">
        <p>
            Kategori galeri dapat dikaitkan dengan <span class="font-semibold">tipe kamar tertentu</span> (misalnya
            <em>Superior Room</em>, <em>Deluxe Room</em>) atau dibiarkan umum untuk area seperti lobby, restoran,
            meeting room, dll. Item galeri (foto/video) dikelola per kategori.
        </p>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-3 py-2 text-left font-semibold text-slate-700">Nama</th>
                    <th class="px-3 py-2 text-left font-semibold text-slate-700">Slug</th>
                    <th class="px-3 py-2 text-left font-semibold text-slate-700">Tipe Kamar</th>
                    <th class="px-3 py-2 text-center font-semibold text-slate-700">Urutan</th>
                    <th class="px-3 py-2 text-center font-semibold text-slate-700">Aktif</th>
                    <th class="px-3 py-2 text-center font-semibold text-slate-700">Item</th>
                    <th class="px-3 py-2 text-right font-semibold text-slate-700">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $cat)
                    <tr class="border-b border-slate-100 hover:bg-slate-50/60">
                        {{-- Nama --}}
                        <td class="px-3 py-2 align-top">
                            <div class="font-semibold text-slate-900 text-xs">
                                {{ $cat->name }}
                            </div>
                            @if ($cat->description ?? false)
                                <div class="text-[11px] text-slate-500 mt-0.5 line-clamp-2">
                                    {{ $cat->description }}
                                </div>
                            @endif
                        </td>

                        {{-- Slug --}}
                        <td class="px-3 py-2 align-top text-[11px] text-slate-600">
                            {{ $cat->slug }}
                        </td>

                        {{-- Tipe kamar terkait --}}
                        <td class="px-3 py-2 align-top text-[11px] text-slate-600">
                            @if ($cat->roomType)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[11px] border border-blue-100">
                                    {{ $cat->roomType->name }}
                                </span>
                            @else
                                <span class="text-[11px] text-slate-400 italic">Umum / Fasilitas</span>
                            @endif
                        </td>

                        {{-- Urutan --}}
                        <td class="px-3 py-2 align-top text-center text-[11px] text-slate-700">
                            {{ $cat->display_order }}
                        </td>

                        {{-- Aktif --}}
                        <td class="px-3 py-2 align-top text-center">
                            @if ($cat->is_active)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] border border-emerald-100">
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[11px] border border-slate-200">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        {{-- Item galeri --}}
                        <td class="px-3 py-2 align-top text-center">
                            <a href="{{ route('admin.galleries.items.index', $cat->id) }}"
                               class="inline-flex items-center px-2 py-1 rounded-md border border-slate-300 bg-white text-[11px] text-slate-700 hover:bg-slate-50">
                                Kelola Item
                            </a>
                        </td>

                        {{-- Aksi --}}
                        <td class="px-3 py-2 align-top text-right">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('admin.galleries.edit', $cat->id) }}"
                                   class="px-2 py-1 rounded-md border border-slate-300 bg-white text-[11px] text-slate-700 hover:bg-slate-50">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.galleries.destroy', $cat->id) }}"
                                      onsubmit="return confirm('Hapus kategori ini beserta semua item?');">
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
                            Belum ada kategori galeri. Klik
                            <a href="{{ route('admin.galleries.create') }}" class="text-blue-600 hover:underline">
                                tambah kategori
                            </a>
                            untuk membuat kategori baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
