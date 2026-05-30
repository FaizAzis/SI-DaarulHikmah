@extends('layouts.mobile')

@section('title', 'Dashboard')

@section('content')
@php
    $user = Auth::user();
    // Menggunakan objek $santri yang disuplai langsung oleh Controller hasil kalkulasi terpusat
@endphp

<div class="pb-32">
    <div class="px-6 pt-8 pb-4 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">
                Halo, {{ $user->name }}!
            </h1>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Portal Wali Santri</p>
        </div>

        <div class="relative">
            <button class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-slate-50 shadow-sm active:scale-90 transition-transform">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                </svg>
            </button>
            <span class="absolute top-3 right-3 w-2.5 h-2.5 bg-red-500 border-2 border-white rounded-full"></span>
        </div>
    </div>

    <div class="px-6 mt-4">
        @if ($santri)
        <div class="relative overflow-hidden bg-white rounded-[32px] p-6 shadow-xl shadow-slate-200/40 border border-slate-50 group">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-slate-50 rounded-full opacity-60 group-hover:scale-150 transition-transform duration-700"></div>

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
                        <p class="text-[11px] font-bold text-slate-400 mt-0.5">
                            NIS: {{ $santri->nis }} • Kelas {{ $santri->kelas }}
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4 mt-6 pt-6 border-t border-slate-50">
                    {{-- Metrik 1: Jumlah Kehadiran Setor Sebulan --}}
                    <div class="text-center">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Setoran</p>
                        <p class="text-sm font-black text-slate-800">{{ $frekuensi }}x</p>
                        <span class="text-[8px] font-bold text-slate-400 block -mt-0.5 uppercase">Bulan Ini</span>
                    </div>

                    {{-- Metrik 2: Total Volume Pencapaian Ayat Kumulatif --}}
                    <div class="text-center border-x border-slate-50">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Volume</p>
                        <p class="text-sm font-black text-emerald-600">{{ $total_ayat }}</p>
                        <span class="text-[8px] font-bold text-slate-400 block -mt-0.5 uppercase">Ayat</span>
                    </div>

                    {{-- Metrik 3: Kondisi Status Hasil Evaluasi Threshold --}}
                    <div class="text-center">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Kondisi</p>
                        @if($status_kondisi === 'Kritis')
                            <p class="text-sm font-black text-rose-600 animate-pulse">Kritis</p>
                            <span class="text-[7px] font-black text-rose-400 bg-rose-50 px-1 py-0.5 rounded uppercase block mx-auto w-max mt-0.5">Butuh Up</span>
                        @else
                            <p class="text-sm font-black text-emerald-600">Aman</p>
                            <span class="text-[7px] font-black text-emerald-500 bg-emerald-50 px-1 py-0.5 rounded uppercase block mx-auto w-max mt-0.5">Lancar</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @else
        {{-- KONDISI BELUM TERHUBUNG: Terbungkus rapi dalam kartu putih premium --}}
        <div class="bg-white rounded-[32px] p-6 text-center border border-slate-100 shadow-xl shadow-slate-200/30 relative overflow-hidden">

            {{-- Ilustrasi SVG Minimalis --}}
            <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-[24px] flex items-center justify-center mx-auto mb-4 mt-2 shadow-inner">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                </svg>
            </div>

            {{-- Informasi Kendala Bahasa Awam --}}
            <div class="space-y-1 px-2">
                <span class="text-[9px] font-black text-amber-600 uppercase tracking-widest bg-amber-50 px-2 py-0.5 rounded-md">
                    Akses Terbatas
                </span>
                <h3 class="text-sm font-black text-slate-800 pt-1.5 uppercase tracking-tight">Akun Belum Tertaut</h3>
                <p class="text-[11px] font-medium text-slate-400 leading-relaxed">
                    Sistem mendeteksi profil Bapak/Ibu Wali belum terhubung dengan data akademik ananda di pondok pesantren.
                </p>
            </div>

            {{-- Kotak Informasi Token/ID Wali --}}
            <div class="mt-5 p-3.5 rounded-2xl bg-slate-50 border border-slate-100/80 flex items-center justify-between text-left">
                <div>
                    <span class="text-[8px] font-black text-slate-400 uppercase tracking-wider block">ID Pengguna Anda</span>
                    <span class="text-xs font-mono font-bold text-slate-700">#DH-{{ str_pad(auth()->id(), 4, '0', STR_PAD_LEFT) }}</span>
                </div>

                {{-- CTA: Tombol Salin Instan --}}
                <button @click="navigator.clipboard.writeText('DH-{{ str_pad(auth()->id(), 4, '0', STR_PAD_LEFT) }}'); alert('ID Berhasil disalin!')"
                    class="px-3 py-1.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-[10px] font-bold uppercase tracking-wider shadow-sm active:scale-95 transition-all">
                    Salin ID
                </button>
            </div>

            {{-- Tombol Bantuan Hubungi Admin --}}
            <a href="https://wa.me/6281234567890?text=Assalamu'alaikum%20Admin%20Daarul%20Hikmah,%20saya%20Wali%20Santri%20dengan%20ID%20DH-{{ str_pad(auth()->id(), 4, '0', STR_PAD_LEFT) }}%20ingin%20menghubungkan%20akun%20monitoring."
               target="_blank"
               class="mt-4 w-full py-3 rounded-2xl bg-slate-800 hover:bg-slate-900 text-white font-black text-xs uppercase tracking-widest shadow-md shadow-slate-200 flex items-center justify-center gap-2 transition active:scale-[0.98]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                Hubungi Admin Pondok
            </a>
        </div>
        @endif
    </div>

    <div class="px-6 mt-10">
        <div class="grid grid-cols-4 gap-2">
            <a href="{{ route('user.tahfidz.index') }}" class="flex flex-col items-center group">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-2 group-active:scale-90 transition-transform shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-tighter">Hafalan</span>
            </a>

            <a href="#" class="flex flex-col items-center group">
                <div class="w-14 h-14 bg-orange-50 text-orange-500 rounded-2xl flex items-center justify-center mb-2 group-active:scale-90 transition-transform shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                </div>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-tighter">Tagihan</span>
            </a>

            <a href="#" class="flex flex-col items-center group">
                <div class="w-14 h-14 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center mb-2 group-active:scale-90 transition-transform shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-tighter">Poin</span>
            </a>

            <a href="{{ route('user.profile') }}" class="flex flex-col items-center group">
                <div class="w-14 h-14 bg-purple-50 text-purple-500 rounded-2xl flex items-center justify-center mb-2 group-active:scale-90 transition-transform shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-tighter">Profil</span>
            </a>
        </div>
    </div>

    <div class="px-6 mt-10">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.3em]">Agenda Pondok</h3>
            <span class="text-[9px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">Lihat Semua</span>
        </div>

        <div class="space-y-4">
            @foreach([
                ['title'=>"Tasmi Al-Qur'an Juz 30",'time'=>'Besok • 08:00 WIB', 'color' => 'emerald'],
                ['title'=>'Libur Kenaikan Kelas','time'=>'25 Juni 2026', 'color' => 'blue']
            ] as $item)
            <div class="bg-white p-5 rounded-[28px] border border-slate-50 flex items-center gap-4 hover:shadow-md transition-shadow">
                <div class="w-10 h-10 bg-{{ $item['color'] }}-50 text-{{ $item['color'] }}-600 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-[13px] font-black text-slate-800 leading-tight">{{ $item['title'] }}</p>
                    <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-wider">{{ $item['time'] }}</p>
                </div>
                <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
