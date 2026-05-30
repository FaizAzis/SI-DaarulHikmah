@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-8" x-data="{ currentFilter: 'semua', showHelp: false }" x-cloak>

    {{-- Header Modul --}}
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-[20px] bg-emerald-50 flex items-center justify-center text-emerald-600 shadow-inner">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-black text-slate-800 tracking-tight uppercase">Smart Insight</h1>
                <p class="text-xs text-slate-400 font-bold tracking-wider uppercase mt-0.5">Segmentasi Kemampuan Hafalan Santri Aktual</p>
            </div>
        </div>

        <button @click="showHelp = true"
            class="flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-black uppercase tracking-widest transition-all">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Cara Kerja
        </button>
    </div>

    {{-- Info Ringkasan Eksekutif --}}
    <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-[32px] p-6 text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-8 -bottom-8 text-slate-700/20 pointer-events-none">
            <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 20 20"><path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path><path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path></svg>
        </div>
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="space-y-1">
                <span class="text-[10px] font-black text-emerald-400 uppercase tracking-widest">Kondisi Kolektif Santri</span>
                <h2 class="text-xl font-bold leading-tight">
                    Terdeteksi <span class="text-rose-400 underline decoration-2 font-black">{{ count($santri_kritis) }} santri</span> masuk dalam <br class="hidden sm:inline">kategori kritis (perlu bimbingan intensif).
                </h2>
            </div>
            <div class="bg-white/10 backdrop-blur-md px-6 py-4 rounded-2xl text-center min-w-[140px]">
                <p class="text-[9px] font-black text-slate-300 uppercase tracking-wider">Indeks Kelancaran</p>
                <p class="text-3xl font-black text-emerald-400 mt-1">{{ 100 - $rasio_kritis }}%</p>
                <p class="text-[9px] text-slate-400 font-medium mt-0.5">Santri Berjalan Sesuai Target</p>
            </div>
        </div>
    </div>

    {{-- (Posisikan di bawah info ringkasan besar hitam) --}}

    {{-- KELOMPOK WIDGET UTAMA (UX: Membaca Kesehatan Data dalam 3 Detik) --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        {{-- Widget 1: Total Capaian Ayat --}}
        <div class="bg-white p-5 rounded-[24px] border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <div>
                <span class="text-[9px] font-black text-slate-400 uppercase tracking-wider block">Produktivitas Pondok</span>
                <h3 class="text-lg font-black text-slate-800 mt-0.5">
                    {{ number_format($total_ayat_all) }} <span class="text-[10px] font-medium text-slate-400">Ayat Disetor</span>
                </h3>
            </div>
        </div>

        {{-- Widget 2: Rata-Rata Kehadiran Setoran --}}
        <div class="bg-white p-5 rounded-[24px] border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div>
                <span class="text-[9px] font-black text-slate-400 uppercase tracking-wider block">Rata Keaktifan Anak</span>
                <h3 class="text-lg font-black text-slate-800 mt-0.5">
                    {{ $rata_frekuensi }}x <span class="text-[10px] font-medium text-slate-400">Setor / Bulan</span>
                </h3>
            </div>
        </div>

        {{-- Widget 3: Rata-Rata Kualitas Predikat Hafalan --}}
        <div class="bg-white p-5 rounded-[24px] border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                </svg>
            </div>
            <div>
                <span class="text-[9px] font-black text-slate-400 uppercase tracking-wider block">Standar Kelancaran</span>
                <h3 class="text-lg font-black text-slate-800 mt-0.5">
                    Predikat <span class="text-amber-600 font-black">"{{ $rata_skor_huruf }}"</span>
                </h3>
            </div>
        </div>

    </div>

    {{-- (Di bawahnya baru masuk kode filter button "Semua", "Perlu Bimbingan", dst...) --}}

    {{-- Filter Bar Sederhana --}}
    <div class="flex flex-wrap gap-2">
        <button @click="currentFilter = 'semua'"
            :class="currentFilter === 'semua' ? 'bg-slate-800 text-white shadow-md' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
            class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all">
            Semua ({{ $total_aktif }})
        </button>
        <button @click="currentFilter = 'kritis'"
            :class="currentFilter === 'kritis' ? 'bg-rose-600 text-white shadow-md shadow-rose-100' : 'bg-rose-50 text-rose-700 hover:bg-rose-100'"
            class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-rose-400 animate-pulse"></span>
            Perlu Bimbingan ({{ count($santri_kritis) }})
        </button>
        <button @click="currentFilter = 'aman'"
            :class="currentFilter === 'aman' ? 'bg-emerald-600 text-white shadow-md shadow-emerald-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100'"
            class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
            Lancar / Aman ({{ count($santri_aman) }})
        </button>
    </div>

    {{-- Grid List Tampilan Data Santri Aktual --}}
    <div class="space-y-4">

        {{-- LIST: KATEGORI KRITIS (MERAH) --}}
        @foreach($santri_kritis as $santri)
            <div x-show="currentFilter === 'semua' || currentFilter === 'kritis'" x-transition
                class="bg-white p-5 rounded-[24px] border border-slate-100 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4 group hover:shadow-md transition-all">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-rose-50 flex items-center justify-center text-rose-600 flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">{{ $santri->namaLengkap }}</h4>
                        <p class="text-[11px] text-slate-400 font-medium">NIS {{ $santri->nis }} • Kelas {{ $santri->kelas }}</p>
                        <div class="mt-2 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-rose-50/70 text-rose-700 text-[10px] font-bold">
                            <span class="w-1 h-1 rounded-full bg-rose-500"></span>
                            Evaluasi: {{ $santri->kesimpulan_masalah }}
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-between sm:justify-end gap-6 border-t sm:border-t-0 pt-3 sm:pt-0 border-slate-100">
                    <div class="text-left sm:text-center">
                        <span class="text-[9px] font-black text-slate-400 uppercase block tracking-wider">Frekuensi</span>
                        <span class="text-sm font-black text-slate-700">{{ $santri->frekuensi }}x Setor</span>
                    </div>
                    <div class="text-left sm:text-center">
                        <span class="text-[9px] font-black text-slate-400 uppercase block tracking-wider">Total Ayat</span>
                        <span class="text-sm font-black text-slate-700">{{ $santri->total_ayat }}</span>
                    </div>
                    <div class="text-right sm:text-center">
                        <span class="text-[9px] font-black text-slate-400 uppercase block tracking-wider">Rata-Rata</span>
                        <span class="inline-block px-3 py-1 rounded-lg bg-rose-50 text-rose-600 text-xs font-black mt-1">
                            Skor {{ $santri->skor_nilai }}
                        </span>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- LIST: KATEGORI AMAN (HIJAU) --}}
        @foreach($santri_aman as $santri)
            <div x-show="currentFilter === 'semua' || currentFilter === 'aman'" x-transition
                class="bg-white p-5 rounded-[24px] border border-slate-100 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4 group hover:shadow-md transition-all">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">{{ $santri->namaLengkap }}</h4>
                        <p class="text-[11px] text-slate-400 font-medium">NIS {{ $santri->nis }} • Kelas {{ $santri->kelas }}</p>
                        <div class="mt-2 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-50/70 text-emerald-700 text-[10px] font-bold">
                            <span class="w-1 h-1 rounded-full bg-emerald-500"></span>
                            Status: Progres hafalan berjalan normal sesuai standard
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-between sm:justify-end gap-6 border-t sm:border-t-0 pt-3 sm:pt-0 border-slate-100">
                    <div class="text-left sm:text-center">
                        <span class="text-[9px] font-black text-slate-400 uppercase block tracking-wider">Frekuensi</span>
                        <span class="text-sm font-black text-slate-700">{{ $santri->frekuensi }}x Setor</span>
                    </div>
                    <div class="text-left sm:text-center">
                        <span class="text-[9px] font-black text-slate-400 uppercase block tracking-wider">Total Ayat</span>
                        <span class="text-sm font-black text-slate-700">{{ $santri->total_ayat }}</span>
                    </div>
                    <div class="text-right sm:text-center">
                        <span class="text-[9px] font-black text-slate-400 uppercase block tracking-wider">Rata-Rata</span>
                        <span class="inline-block px-3 py-1 rounded-lg bg-emerald-50 text-emerald-600 text-xs font-black mt-1">
                            Skor {{ $santri->skor_nilai }}
                        </span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- POP-UP MODAL: PENJELASAN LOGIKA DATA SKRIPSI --}}
    <div x-show="showHelp" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div class="bg-white rounded-[32px] w-full max-w-xl p-6 sm:p-8 shadow-2xl relative max-h-[85vh] overflow-y-auto" @click.away="showHelp = false">

            <button @click="showHelp = false" class="absolute top-5 right-5 w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <div class="mb-6">
                <span class="text-[9px] font-black text-emerald-600 uppercase tracking-widest block mb-1">Metodologi Sistem</span>
                <h3 class="text-xl font-bold text-slate-800 tracking-tight">Eksplorasi Parameter & Aturan</h3>
                <p class="text-xs text-slate-400 mt-1">Bagaimana log mentah phpMyAdmin dirubah menjadi visualisasi kondisi?</p>
            </div>

            <div class="space-y-5 text-slate-600 text-xs leading-relaxed">
                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 space-y-2">
                    <h4 class="font-bold text-slate-800 uppercase tracking-wide text-[10px]">1. Perhitungan Jumlah Ayat Eksplisit</h4>
                    <p class="text-slate-500">Sistem mengalkulasi selisih kolom basis data menggunakan rumus matematika kumulatif:</p>
                    <code class="block p-2 bg-slate-800 text-emerald-400 font-mono rounded-lg text-center text-[11px]">
                        Volume = (ayat_akhir - ayat_mulai) + 1
                    </code>
                </div>

                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 space-y-2">
                    <h4 class="font-bold text-slate-800 uppercase tracking-wide text-[10px]">2. Nilai Kriteria Batas Kritis (Rule-Based Threshold)</h4>
                    <p class="text-slate-500">Santri otomatis dimasukkan ke kelompok <strong>Perlu Bimbingan (Merah)</strong> jika memenuhi salah satu kondisi:</p>
                    <ul class="list-disc pl-4 space-y-1 text-slate-500 font-medium">
                        <li><strong>Frekuensi Setoran</strong> kurang dari <span class="text-rose-600 font-bold">6 kali</span> dalam 30 hari terakhir.</li>
                        <li><strong>Rata-Rata Predikat</strong> di bawah bobot nilai <span class="text-rose-600 font-bold">2.50</span> (Setara di bawah predikat B-).</li>
                    </ul>
                </div>

                <p class="text-[11px] text-slate-400 bg-emerald-50/50 text-emerald-800 p-3.5 rounded-xl border border-emerald-100/50 font-medium">
                    💡 <strong>Koneksi Bab 3 Skripsi:</strong> Tiga parameter yang dihitung di halaman ini (Frekuensi, Volume Ayat, Rata-rata Skor) merupakan data fitur utama yang nantinya disuapkan ke skrip Python untuk pemetaan klastering otomatis.
                </p>
            </div>

            <button @click="showHelp = false" class="mt-6 w-full py-3.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-black text-xs uppercase tracking-widest transition">
                Saya Mengerti
            </button>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
