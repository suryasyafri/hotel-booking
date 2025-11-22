{{-- resources/views/admin/room_types/index.blade.php --}}
@extends('admin.layout')

@section('title', 'Tipe Kamar')

@section('content')
    <div class="mb-4 flex items-center justify-between gap-2">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">
                Tipe Kamar
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Kelola daftar tipe kamar, kapasitas, dan akses ke paket serta allotment.
            </p>
        </div>

        <a href="{{ route('admin.room_types.create') }}"
           class="inline-flex items-center px-3 py-2 rounded-lg bg-blue-600 text-white text-xs font-medium hover:bg-blue-700">
            + Tambah Tipe Kamar
        </a>
    </div>

    @if (session('success'))
        <div class="mb-3 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-800 text-xs px-3 py-2">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-3 py-2 text-left font-semibold text-slate-700">Nama</th>
                    <th class="px-3 py-2 text-center font-semibold text-slate-700 w-20">Max Tamu</th>
                    <th class="px-3 py-2 text-left font-semibold text-slate-700 w-32">Tipe Bed</th>
                    <th class="px-3 py-2 text-center font-semibold text-slate-700 w-32">Pref. Bed</th>
                    <th class="px-3 py-2 text-center font-semibold text-slate-700 w-20">Aktif</th>
                    <th class="px-3 py-2 text-center font-semibold text-slate-700 w-24">Paket</th>
                    <th class="px-3 py-2 text-center font-semibold text-slate-700 w-28">Allotment</th>
                    <th class="px-3 py-2 text-right font-semibold text-slate-700 w-32">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($roomTypes as $rt)
                    <tr class="border-b border-slate-100 hover:bg-slate-50/70">
                        {{-- Nama + deskripsi kecil --}}
                        <td class="px-3 py-2 align-top">
                            <div class="text-xs font-semibold text-slate-900">
                                {{ $rt->name }}
                            </div>
                            @if ($rt->size)
                                <div class="text-[11px] text-slate-500">
                                    Luas: {{ $rt->size }}
                                </div>
                            @endif
                            @if ($rt->description)
                                <div class="mt-0.5 text-[11px] text-slate-400 line-clamp-2">
                                    {{ $rt->description }}
                                </div>
                            @endif
                        </td>

                        {{-- Max guest --}}
                        <td class="px-3 py-2 align-top text-center text-xs text-slate-700">
                            {{ $rt->max_guest }}
                        </td>

                        {{-- Bed type --}}
                        <td class="px-3 py-2 align-top text-xs text-slate-700">
                            {{ $rt->bed_type ?: '-' }}
                        </td>

                        {{-- Allow bed preference --}}
                        <td class="px-3 py-2 align-top text-center">
                            @if ($rt->allow_bed_preference)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-100 text-emerald-700 text-[11px]">
                                    Ya
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 border border-slate-200 text-slate-500 text-[11px]">
                                    Tidak
                                </span>
                            @endif
                        </td>

                        {{-- Active --}}
                        <td class="px-3 py-2 align-top text-center">
                            @if ($rt->is_active)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-100 text-emerald-700 text-[11px]">
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 border border-slate-200 text-slate-500 text-[11px]">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        {{-- Paket --}}
                        <td class="px-3 py-2 align-top text-center">
                            <a href="{{ route('admin.room_types.packages.index', $rt->id) }}"
                               class="inline-flex items-center px-2 py-1 rounded-md border border-slate-300 bg-white text-[11px] text-slate-700 hover:bg-slate-50">
                                Paket
                            </a>
                        </td>

                        {{-- Allotment --}}
                        <td class="px-3 py-2 align-top text-center">
                            <a href="{{ route('admin.room_types.allotments.index', $rt->id) }}"
                               class="inline-flex items-center px-2 py-1 rounded-md border border-slate-300 bg-white text-[11px] text-slate-700 hover:bg-slate-50">
                                Allotment
                            </a>
                        </td>

                        {{-- Aksi: Edit + Nonaktifkan --}}
                        <td class="px-3 py-2 align-top text-right">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('admin.room_types.edit', $rt->id) }}"
                                   class="px-2 py-1 rounded-md border border-slate-300 bg-white text-[11px] text-slate-700 hover:bg-slate-50">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.room_types.destroy', $rt->id) }}"
                                      onsubmit="return confirm('Nonaktifkan tipe kamar ini?');">
                                    @csrf
                                    <button type="submit"
                                            class="px-2 py-1 rounded-md border border-red-200 bg-red-50 text-[11px] text-red-700 hover:bg-red-100">
                                        Nonaktifkan
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-3 py-4 text-center text-xs text-slate-500">
                            Belum ada tipe kamar.
                            Klik
                            <a href="{{ route('admin.room_types.create') }}" class="text-blue-600 hover:underline">
                                tambah tipe kamar
                            </a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
