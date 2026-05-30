@extends('layouts.mobile')

@section('title', 'Riwayat Hafalan')

@section('content')
    <div class="pb-32">
        <div class="bg-emerald-900 rounded-b-[40px] px-6 pt-12 pb-20 relative overflow-hidden shadow-2xl shadow-emerald-900/20">
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <svg class="w-48 h-48 absolute -right-8 -bottom-8 rotate-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>

            <a href="{{ route('user.dashboard') }}"
                class="relative z-10 w-11 h-11 flex items-center justify-center rounded-2xl bg-white/10 backdrop-blur-xl border border-white/20 text-white active:scale-90 transition-transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>

            <div class="mt-6 relative z-10">
                <h1 class="text-2xl font-black text-white tracking-tight">Riwayat Hafalan</h1>
                <p class="text-xs text-emerald-200/80 mt-1 font-medium italic">Monitoring progres harian ananda</p>
            </div>
        </div>

        <div class="px-6 -mt-10 relative z-20">
            <div class="bg-white rounded-3xl p-5 shadow-xl shadow-slate-200/50 border border-slate-50 flex justify-between items-center">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-0.5">Total Setoran</p>
                    <div class="flex items-baseline gap-1">
                        <p class="text-sm font-black text-slate-800">
                            {{ method_exists($riwayat, 'total') ? $riwayat->total() : $riwayat->count() }}
                        </p>
                        <p class="text-[10px] font-bold text-emerald-600 uppercase">Aktivitas</p>
                    </div>
                </div>

                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-[20px] flex items-center justify-center shadow-inner">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="px-6 mt-8">
            <div class="flex items-center justify-between mb-5 px-1">
                <h3 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">Aktivitas Terbaru</h3>
                <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-lg">
                    {{ $santri->namaLengkap ?? 'Ananda' }}
                </span>
            </div>

            <div class="space-y-4">
                @forelse ($riwayat as $item)
                    @php
                        $style = match ($item->predikat) {
                            'A' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-100'],
                            'B' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-100'],
                            'C' => ['bg' => 'bg-orange-50', 'text' => 'text-orange-700', 'border' => 'border-orange-100'],
                            default => ['bg' => 'bg-slate-50', 'text' => 'text-slate-700', 'border' => 'border-slate-100'],
                        };
                    @endphp

                    <div class="bg-white border border-slate-100 rounded-[28px] p-4 flex items-center gap-4 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden">

                        <div class="w-12 h-12 rounded-2xl {{ $style['bg'] }} {{ $style['text'] }} flex items-center justify-center shadow-inner shrink-0 relative">
                            <svg class="w-5 h-5 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h4 class="text-[13px] font-extrabold text-slate-800 leading-tight truncate">
                                    {{ $item->surah->nama_surah }}
                                </h4>
                                {{-- SINKRONISASI BADGE TIPE SETORAN BARU --}}
                                @if($item->tipe_setoran === 'ziyadah')
                                    <span class="text-[8px] font-black uppercase bg-purple-50 text-purple-600 px-1.5 py-0.5 rounded tracking-wide">Ziyadah</span>
                                @else
                                    <span class="text-[8px] font-black uppercase bg-blue-50 text-blue-600 px-1.5 py-0.5 rounded tracking-wide">Murojaah</span>
                                @endif
                            </div>

                            <div class="flex items-center gap-2 mt-1">
                                <p class="text-[10px] font-bold text-slate-400">Ayat {{ $item->ayat_mulai }}-{{ $item->ayat_akhir }}</p>
                                <span class="w-1 h-1 rounded-full bg-slate-200"></span>
                                <p class="text-[10px] font-black text-emerald-600 italic">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
                                </p>
                            </div>

                            @if ($item->catatan)
                                <p class="text-[10px] text-slate-400 mt-1.5 leading-relaxed italic line-clamp-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 text-slate-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                                    </svg>
                                    {{ $item->catatan }}
                                </p>
                            @endif
                        </div>

                        <div class="text-center shrink-0">
                            <span class="flex items-center justify-center w-8 h-8 rounded-xl font-black text-sm {{ $style['bg'] }} {{ $style['text'] }} border {{ $style['border'] }}">
                                {{ $item->predikat }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="bg-white border-2 border-dashed border-slate-100 rounded-[32px] p-10 text-center">
                        <svg class="w-10 h-10 text-slate-200 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5M5 19v-4a2 2 0 00-2-2h4m5-6h2m1 4h3m-4 0h4m-1 4h1m-1 4h1"></path>
                        </svg>
                        <p class="text-[11px] font-bold text-slate-400 italic">Belum ada rekaman hafalan.</p>
                    </div>
                @endforelse
            </div>

            @if (method_exists($riwayat, 'lastPage') && $riwayat->lastPage() > 1)
    <div class="fixed bottom-20 left-1/2 -translate-x-1/2 w-full max-w-md px-6 z-40">
        <div class="bg-white/90 backdrop-blur border border-slate-100 rounded-2xl px-4 py-3 shadow-lg flex items-center justify-between">

            {{-- Tombol Prev --}}
            @if ($riwayat->onFirstPage())
                            {{-- Jika di halaman pertama, tombol dimatikan (Disabled State) --}}
                            <span class="flex items-center gap-1.5 text-xs font-bold text-slate-300 select-none">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                                Prev
                            </span>
                        @else
                            {{-- Jika di halaman 2 atau lebih, tombol aktif bisa diklik --}}
                            <a href="{{ $riwayat->previousPageUrl() }}"
                                class="flex items-center gap-1.5 text-xs font-bold text-emerald-600 active:scale-95 transition">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                                Prev
                            </a>
                        @endif
                        
                        {{-- Informasi Halaman --}}
                        <div class="px-3 py-1 bg-slate-50 rounded-lg border text-xs font-black text-slate-500">
                            {{ $riwayat->currentPage() }} / {{ $riwayat->lastPage() }}
                        </div>
                    
                        {{-- Tombol Next --}}
                        @if ($riwayat->hasMorePages())
                            {{-- Jika masih ada halaman selanjutnya --}}
                            <a href="{{ $riwayat->nextPageUrl() }}"
                                class="flex items-center gap-1.5 text-xs font-bold text-emerald-600 active:scale-95 transition">
                                Next
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        @else
                            {{-- Jika sudah mentok di halaman terakhir --}}
                            <span class="flex items-center gap-1.5 text-xs font-bold text-slate-300 select-none">
                                Next
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                            </span>
                        @endif
                        
                    </div>
                </div>
            @endif

        </div>
    </div>
@endsection
