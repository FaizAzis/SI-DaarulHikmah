@extends('layouts.mobile')

@section('title', 'Dashboard')

@section('content')
@php
    $user = Auth::user();
    // Menggunakan relasi tunggal 'santri' agar konsisten dengan Model User
    $santri = $user->santri ?? null;
@endphp

<div class="pb-32">
    <!-- 1. GREETING & NOTIFICATION -->
    <div class="px-6 pt-8 pb-4 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">
                Halo, {{ $user->name }}!
            </h1>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Portal Wali Santri</p>
        </div>

        <div class="relative">
            <button class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-slate-50 shadow-sm active:scale-90 transition-transform">
                <i class="fa-solid fa-bell text-slate-400 text-lg"></i>
            </button>
            <span class="absolute top-3 right-3 w-2.5 h-2.5 bg-red-500 border-2 border-white rounded-full"></span>
        </div>
    </div>

    <!-- 2. SANTRI PREMIUM CARD -->
    <div class="px-6 mt-4">
        @if ($santri)
        <div class="relative overflow-hidden bg-white rounded-[32px] p-6 shadow-xl shadow-slate-200/50 border border-slate-50 group">
            <!-- Decorative Element -->
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700"></div>

            <div class="relative z-10">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-100">
                        <span class="text-xl font-black text-white">{{ strtoupper(substr($santri->namaLengkap, 0, 1)) }}</span>
                    </div>

                    <div class="flex-1">
                        <span class="text-[9px] font-black text-emerald-600 uppercase tracking-[0.2em] bg-emerald-50 px-2 py-0.5 rounded-md">Santri Aktif</span>
                        <h2 class="text-base font-black text-slate-800 mt-1 leading-tight uppercase">
                            {{ $santri->namaLengkap }}
                        </h2>
                        <p class="text-[11px] font-bold text-slate-400 mt-0.5 italic">
                            NIS: {{ $santri->nis }} • Kelas {{ $santri->kelas }}
                        </p>
                    </div>
                </div>

                <!-- QUICK STATS -->
                <div class="grid grid-cols-3 gap-4 mt-6 pt-6 border-t border-slate-50">
                    <div class="text-center">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Hafalan</p>
                        <p class="text-sm font-black text-emerald-600">{{ $santri->tahfidzs_count ?? 0 }} <span class="text-[8px] opacity-50">JUZ</span></p>
                    </div>
                    <div class="text-center border-x border-slate-50">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Log</p>
                        <p class="text-sm font-black text-slate-800">{{ $santri->tahfidzs->count() ?? 0 }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Status</p>
                        <p class="text-sm font-black text-blue-600 italic">A+</p>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="bg-white rounded-[32px] p-8 text-center border-2 border-dashed border-slate-100">
            <div class="w-14 h-14 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-link-slash text-slate-300 text-xl"></i>
            </div>
            <p class="text-xs font-bold text-slate-400 leading-relaxed italic">
                Data santri belum ditautkan.<br>Silahkan hubungi admin akademik.
            </p>
        </div>
        @endif
    </div>

    <!-- 3. GRID MENU (Clean Aesthetic) -->
    <div class="px-6 mt-10">
        <div class="grid grid-cols-4 gap-2">
            <!-- Menu Item -->
            <a href="{{ route('user.tahfidz.index') }}" class="flex flex-col items-center group">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-2 group-active:scale-90 transition-transform shadow-sm">
                    <i class="fa-solid fa-book-quran text-lg"></i>
                </div>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-tighter">Hafalan</span>
            </a>

            <a href="#" class="flex flex-col items-center group">
                <div class="w-14 h-14 bg-orange-50 text-orange-500 rounded-2xl flex items-center justify-center mb-2 group-active:scale-90 transition-transform shadow-sm">
                    <i class="fa-solid fa-wallet text-lg"></i>
                </div>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-tighter">Tagihan</span>
            </a>

            <a href="#" class="flex flex-col items-center group">
                <div class="w-14 h-14 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center mb-2 group-active:scale-90 transition-transform shadow-sm">
                    <i class="fa-solid fa-shield-heart text-lg"></i>
                </div>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-tighter">Poin</span>
            </a>

            <a href="{{ route('user.profile') }}" class="flex flex-col items-center group">
                <div class="w-14 h-14 bg-purple-50 text-purple-500 rounded-2xl flex items-center justify-center mb-2 group-active:scale-90 transition-transform shadow-sm">
                    <i class="fa-solid fa-user-circle text-lg"></i>
                </div>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-tighter">Profil</span>
            </a>
        </div>
    </div>

    <!-- 4. UPCOMING AGENDA -->
    <div class="px-6 mt-10">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.3em]">Agenda Pondok</h3>
            <span class="text-[9px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">Lihat Semua</span>
        </div>

        <div class="space-y-4">
            @foreach([
                ['title'=>'Tasmi Al-Qur\'an Juz 30','time'=>'Besok • 08:00 WIB', 'color' => 'emerald'],
                ['title'=>'Libur Kenaikan Kelas','time'=>'25 Juni 2026', 'color' => 'blue']
            ] as $item)
            <div class="bg-white p-5 rounded-[28px] border border-slate-50 flex items-center gap-4 hover:shadow-md transition-shadow">
                <div class="w-10 h-10 bg-{{ $item['color'] }}-50 text-{{ $item['color'] }}-600 rounded-xl flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-calendar-check text-sm"></i>
                </div>
                <div class="flex-1">
                    <p class="text-[13px] font-black text-slate-800 leading-tight">{{ $item['title'] }}</p>
                    <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-wider">{{ $item['time'] }}</p>
                </div>
                <i class="fa-solid fa-chevron-right text-slate-200 text-xs"></i>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
