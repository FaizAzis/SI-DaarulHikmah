@extends('layouts.mobile')

@section('title', 'Profil Saya')

@section('content')
@php
    $user = Auth::user();
    $santri = $user->santri ?? null;
@endphp

<div class="pb-28 bg-slate-50 min-h-screen">

    <!-- HEADER -->
    <div class="bg-gradient-to-br from-emerald-900 via-emerald-800 to-emerald-700 px-6 pt-6 pb-20 rounded-b-[32px]">

        <!-- TOP BAR -->
        <div class="flex items-center justify-between mb-6">
            <a href="{{ route('user.dashboard') }}"
               class="w-10 h-10 flex items-center justify-center rounded-xl bg-white/10 text-white">
                <i class="fa-solid fa-chevron-left text-sm"></i>
            </a>

            <span class="text-white text-sm font-semibold">Profil</span>

            <div class="w-10"></div>
        </div>

        <!-- PROFILE -->
        <div class="flex flex-col items-center text-center">

            <div class="relative">
                <div class="w-24 h-24 rounded-2xl bg-white p-1 shadow-md">
                    <img
                        src="{{ $user->profile_photo_path
                            ? asset('storage/'.$user->profile_photo_path)
                            : 'https://ui-avatars.com/api/?name='.urlencode($user->name) }}"
                        class="w-full h-full object-cover rounded-xl"
                    >
                </div>

                <button
                    class="absolute -bottom-2 -right-2 w-8 h-8 rounded-lg bg-white shadow border border-slate-200 text-xs flex items-center justify-center">
                    <i class="fa-solid fa-camera text-slate-600"></i>
                </button>
            </div>

            <h2 class="mt-4 text-lg font-semibold text-white">{{ $user->name }}</h2>
            <p class="text-xs text-emerald-200">{{ $user->email }}</p>

            <div class="mt-2 flex items-center gap-2 text-xs text-emerald-100">
                <span class="w-1.5 h-1.5 bg-green-300 rounded-full"></span>
                Wali Santri Aktif
            </div>

        </div>
    </div>


    <!-- CONTENT CARD (ngambang tapi aman) -->
    <div class="px-6 -mt-14 space-y-6">

        <!-- STATS -->
        <div class="bg-white rounded-2xl shadow-sm p-4 grid grid-cols-3 text-center">

            <div>
                <p class="text-[10px] text-slate-400">Hafalan</p>
                <p class="text-lg font-semibold text-emerald-600">
                    {{ $santri->tahfidzs_count ?? 0 }}
                </p>
            </div>

            <div>
                <p class="text-[10px] text-slate-400">Log</p>
                <p class="text-lg font-semibold text-slate-800">
                    {{ $santri?->tahfidzs?->count() ?? 0 }}
                </p>
            </div>

            <div>
                <p class="text-[10px] text-slate-400">Status</p>
                <p class="text-lg font-semibold text-blue-600">A+</p>
            </div>

        </div>


        @if ($santri)
        <!-- SANTRI -->
        <div class="bg-slate-900 rounded-2xl p-4 text-white flex justify-between items-center">
            <div>
                <p class="text-[10px] text-emerald-400">Data Ananda</p>
                <p class="text-sm font-medium">{{ $santri->namaLengkap }}</p>
            </div>
            <div class="text-right">
                <p class="text-[10px] text-slate-400">Kelas</p>
                <p class="text-sm font-semibold">{{ $santri->kelas }}</p>
            </div>
        </div>
        @endif


        <!-- MENU -->
        {{-- <div class="bg-white rounded-2xl shadow-sm divide-y">

            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-4 px-4 py-4">
                <i class="fa-solid fa-user-gear text-blue-500"></i>
                <span class="text-sm text-slate-700">Informasi Pribadi</span>
            </a>

            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-4 px-4 py-4">
                <i class="fa-solid fa-shield-halved text-orange-500"></i>
                <span class="text-sm text-slate-700">Keamanan</span>
            </a>

            <div class="flex items-center justify-between px-4 py-4">
                <div class="flex items-center gap-4">
                    <i class="fa-solid fa-language text-purple-500"></i>
                    <span class="text-sm text-slate-700">Bahasa</span>
                </div>
                <span class="text-xs text-slate-400">ID</span>
            </div>

        </div> --}}


        <!-- LOGOUT -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full py-4 bg-red-50 text-red-600 rounded-2xl text-sm font-semibold">
                Keluar
            </button>
        </form>

    </div>

</div>
@endsection
