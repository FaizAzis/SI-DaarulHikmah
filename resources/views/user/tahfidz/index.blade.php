@extends('layouts.mobile')

@section('title', 'Riwayat Hafalan')

@section('content')
    <div class="pb-32">
        <!-- HEADER: Dibuat lebih melengkung dan elegan -->
        <div
            class="bg-emerald-900 rounded-b-[40px] px-6 pt-12 pb-20 relative overflow-hidden shadow-2xl shadow-emerald-900/20">
            <div class="absolute inset-0 opacity-10">
                <i class="fa-solid fa-book-quran text-9xl absolute -right-8 -bottom-8 rotate-12"></i>
            </div>

            <a href="{{ route('user.dashboard') }}"
                class="relative z-10 w-11 h-11 flex items-center justify-center rounded-2xl
                  bg-white/10 backdrop-blur-xl border border-white/20 text-white active:scale-90 transition-transform">
                <i class="fa-solid fa-chevron-left text-sm"></i>
            </a>

            <div class="mt-6 relative z-10">
                <h1 class="text-2xl font-black text-white tracking-tight">Riwayat Hafalan</h1>
                <p class="text-xs text-emerald-200/80 mt-1 font-medium italic">Monitoring progres harian ananda</p>
            </div>
        </div>

        <!-- STATS: Efek Floating yang lebih clean -->
        <div class="px-6 -mt-10 relative z-20">
            <div
                class="bg-white rounded-3xl p-5 shadow-xl shadow-slate-200/50 border border-slate-50 flex justify-between items-center">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-0.5">Total Setoran</p>
                    <div class="flex items-baseline gap-1">
                        <p class="text-2xl font-black text-slate-800">{{ $riwayat->total() }}</p>
                        <p class="text-[10px] font-bold text-emerald-600 uppercase">Aktivitas</p>
                    </div>
                </div>

                <div
                    class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-[20px] flex items-center justify-center shadow-inner">
                    <i class="fa-solid fa-chart-line text-xl"></i>
                </div>
            </div>
        </div>

        <!-- CONTENT LIST -->
        <div class="px-6 mt-8">
            <div class="flex items-center justify-between mb-5 px-1">
                <h3 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">Aktivitas Terbaru</h3>
                <span
                    class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-lg">{{ $santri->namaLengkap }}</span>
            </div>

            <div class="space-y-4">
                @forelse ($riwayat as $item)
                    @php
                        $style = match ($item->predikat) {
                            'A' => [
                                'bg' => 'bg-emerald-50',
                                'text' => 'text-emerald-700',
                                'border' => 'border-emerald-100',
                            ],
                            'B' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-100'],
                            'C' => [
                                'bg' => 'bg-orange-50',
                                'text' => 'text-orange-700',
                                'border' => 'border-orange-100',
                            ],
                            default => [
                                'bg' => 'bg-slate-50',
                                'text' => 'text-slate-700',
                                'border' => 'border-slate-100',
                            ],
                        };
                    @endphp

                    <div
                        class="bg-white border border-slate-100 rounded-[28px] p-4 flex items-center gap-4 shadow-sm hover:shadow-md transition-shadow">
                        <!-- ICON -->
                        <div
                            class="w-12 h-12 rounded-2xl {{ $style['bg'] }} {{ $style['text'] }} flex items-center justify-center text-lg shadow-inner shrink-0">
                            <i class="fa-solid fa-quote-left opacity-40"></i>
                        </div>

                        <!-- CONTENT -->
                        <div class="flex-1 min-w-0">
                            <p class="text-[13px] font-extrabold text-slate-800 leading-tight truncate">
                                {{ $item->surah->nama_surah }}
                            </p>
                            <div class="flex items-center gap-2 mt-1">
                                <p class="text-[10px] font-bold text-slate-400">Ayat
                                    {{ $item->ayat_mulai }}-{{ $item->ayat_akhir }}</p>
                                <span class="w-1 h-1 rounded-full bg-slate-200"></span>
                                <p class="text-[10px] font-black text-emerald-600 italic">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
                                </p>
                            </div>

                            <!-- CATATAN: Ditambahkan di sini -->
                            @if ($item->catatan)
                                <p class="text-[10px] text-slate-400 mt-1.5 leading-relaxed italic line-clamp-1">
                                    <i class="fa-solid fa-comment-dots text-[8px] mr-1 opacity-50"></i>
                                    {{ $item->catatan }}
                                </p>
                            @endif
                        </div>

                        <!-- NILAI -->
                        <div class="text-center shrink-0">
                            <span
                                class="flex items-center justify-center w-8 h-8 rounded-xl font-black text-sm {{ $style['bg'] }} {{ $style['text'] }} border {{ $style['border'] }}">
                                {{ $item->predikat }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="bg-white border-2 border-dashed border-slate-100 rounded-[32px] p-10 text-center">
                        <i class="fa-solid fa-folder-open text-3xl text-slate-200 mb-2"></i>
                        <p class="text-[11px] font-bold text-slate-400 italic">Belum ada rekaman hafalan.</p>
                    </div>
                @endforelse
            </div>

            <!-- PAGINATION MINI: Dibuat lebih tebal dan nyaman ditekan -->
            <!-- FIXED PAGINATION -->
            <div class="fixed bottom-20 left-1/2 -translate-x-1/2 w-full max-w-md px-6 z-40">
                <div
                    class="bg-white/90 backdrop-blur border border-slate-100 rounded-2xl px-4 py-3 shadow-lg flex items-center justify-between">

                    {{-- Prev --}}
                    @if ($riwayat->onFirstPage())
                        <span class="flex items-center gap-2 text-xs font-semibold text-slate-300">
                            <i class="fa-solid fa-arrow-left"></i>
                            Prev
                        </span>
                    @else
                        <a href="{{ $riwayat->previousPageUrl() }}"
                            class="flex items-center gap-2 text-xs font-semibold text-emerald-600 active:scale-95 transition">
                            <i class="fa-solid fa-arrow-left"></i>
                            Prev
                        </a>
                    @endif

                    {{-- Page --}}
                    <div class="px-3 py-1 bg-slate-50 rounded-lg border text-xs font-bold text-slate-500">
                        {{ $riwayat->currentPage() }} / {{ $riwayat->lastPage() }}
                    </div>

                    {{-- Next --}}
                    @if ($riwayat->hasMorePages())
                        <a href="{{ $riwayat->nextPageUrl() }}"
                            class="flex items-center gap-2 text-xs font-semibold text-emerald-600 active:scale-95 transition">
                            Next
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    @else
                        <span class="flex items-center gap-2 text-xs font-semibold text-slate-300">
                            Next
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    @endif

                </div>
            </div>

        </div>
    </div>
@endsection
