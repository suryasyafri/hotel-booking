@extends('admin.layout')

@section('title', 'Pengaturan Akun')

@section('content')
    <div class="mb-4">
        <h1 class="text-xl font-semibold text-slate-900">
            Pengaturan Akun
        </h1>
        <p class="text-xs text-slate-500 mt-1">
            Ubah nama, email, dan password login admin.
        </p>
    </div>

    @if (session('success'))
        <div class="mb-3 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-800 text-xs px-3 py-2">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-3 rounded-lg border border-red-200 bg-red-50 text-red-700 text-xs px-3 py-2">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4 max-w-xl">
        <form method="POST" action="{{ route('admin.account.update') }}" class="space-y-4 text-sm">
            @csrf

            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">
                    Nama
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $user->name) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">
                    Email
                </label>
                <input type="email"
                       name="email"
                       value="{{ old('email', $user->email) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Password baru
                    </label>
                    <input type="password"
                           name="password"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                    <p class="mt-1 text-[11px] text-slate-500">
                        Kosongkan jika tidak ingin mengubah password.
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Konfirmasi password baru
                    </label>
                    <input type="password"
                           name="password_confirmation"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500">
                </div>
            </div>

            <div class="pt-3 flex items-center gap-2">
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
