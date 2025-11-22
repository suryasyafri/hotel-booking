{{-- resources/views/admin/allotments/index.blade.php --}}
@extends('admin.layout')

@section('title', 'Allotment Kamar')

@section('content')
    <div class="mb-4 flex items-center justify-between gap-2">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">
                Allotment Kamar
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Pilih tipe kamar yang ingin diatur allotment-nya. Setelah itu Anda akan masuk ke tampilan kalender allotment
                per hari untuk kamar tersebut.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') ?? '#' }}"
           class="hidden md:inline-flex items-center px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    @if ($roomTypes->isEmpty())
        <div class="rounded-xl border border-slate-200 bg-white p-4 text-xs text-slate-500">
            Belum ada tipe kamar. Silakan tambahkan tipe kamar terlebih dahulu di menu
            <span class="font-semibold">Tipe Kamar</span>.
        </div>
    @else
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4">
            <div class="mb-3 flex items-center justify-between gap-2">
                <div class="text-xs text-slate-500">
                    Total tipe kamar:
                    <span class="font-semibold text-slate-700">{{ $roomTypes->count() }}</span>
                </div>
            </div>

            <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($roomTypes as $rt)
                    <div class="border border-slate-200 rounded-lg p-3 flex flex-col justify-between bg-slate-50/60">
                        <div>
                            <div class="text-sm font-semibold text-slate-900">
                                {{ $rt->name }}
                            </div>
                            <div class="text-[11px] text-slate-500 mt-1">
                                Max tamu: {{ $rt->max_guest ?? '-' }}
                                @if ($rt->bed_type)
                                    &middot; {{ $rt->bed_type }}
                                @endif
                            </div>

                            <div class="mt-1 text-[11px]">
                                @if ($rt->is_active)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-100 text-emerald-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 border border-slate-200 text-slate-500">
                                        Nonaktif
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-3 flex items-center justify-between gap-2">
                            <a href="{{ route('admin.room_types.allotments.index', $rt->id) }}"
                               class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-medium hover:bg-blue-700 w-full">
                                Kelola allotment
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection
