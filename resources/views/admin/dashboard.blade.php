@extends('layouts.app')

@section('title', 'Beranda - Daarul Hikmah')

@section('content')
<div class="grid lg:grid-cols-3 gap-8">

    <div class="lg:col-span-2 space-y-8">
        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
            <img src="{{ asset('Masjid DH.jpg') }}" alt="Foto Pondok" class="w-full h-64 object-cover">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-emerald-900 mb-4 tracking-tight">Selamat Datang di Portal Monitoring Santri</h2>
                <p class="text-slate-600 leading-relaxed text-sm">
                    Platform ini disediakan khusus untuk mempermudah Bapak/Ibu Wali Santri dalam memantau perkembangan ananda secara berkala.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.tahfidz') }}" class="p-4 bg-emerald-50 border border-emerald-100 rounded-xl hover:bg-emerald-100 transition text-center shadow-sm group">
                <i class="fa-solid fa-book text-emerald-700 text-2xl mb-2 group-hover:scale-110 transition"></i>
                <p class="text-[10px] font-bold text-emerald-900 uppercase">Input Hafalan</p>
            </a>

            <a href="#" class="p-4 bg-emerald-50 border border-emerald-100 rounded-xl hover:bg-emerald-100 transition text-center shadow-sm group">
                <i class="fa-solid fa-graduation-cap text-emerald-700 text-2xl mb-2 group-hover:scale-110 transition"></i>
                <p class="text-[10px] font-bold text-emerald-900 uppercase">Nilai Akademik</p>
            </a>

            <a href="#" class="p-4 bg-emerald-50 border border-emerald-100 rounded-xl hover:bg-emerald-100 transition text-center shadow-sm group">
                <i class="fa-solid fa-clipboard-check text-emerald-700 text-2xl mb-2 group-hover:scale-110 transition"></i>
                <p class="text-[10px] font-bold text-emerald-900 uppercase">Log Aktivitas</p>
            </a>

            <a href="#" class="p-4 bg-yellow-50 border border-yellow-100 rounded-xl hover:bg-yellow-100 transition text-center shadow-sm group">
                <i class="fa-solid fa-chart-pie text-yellow-700 text-2xl mb-2 group-hover:scale-110 transition"></i>
                <p class="text-[10px] font-bold text-emerald-900 uppercase">Progres Santri</p>
            </a>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <h3 class="font-bold text-emerald-900 border-b border-emerald-100 pb-2 mb-4 flex items-center justify-between">
                Agenda Terbaru
                <span class="bg-emerald-100 text-emerald-700 text-[10px] px-2 py-0.5 rounded">Update</span>
            </h3>
            <ul class="space-y-4">
                <li class="flex gap-3">
                    <div class="bg-slate-100 text-slate-500 w-12 h-12 flex flex-col items-center justify-center rounded shrink-0 font-bold">
                        <span class="text-xs">12</span>
                        <span class="text-[10px] uppercase">Feb</span>
                    </div>
                    <p class="text-xs font-medium leading-tight text-slate-700 hover:text-emerald-700 cursor-pointer transition">Ujian Akhir Semester Genap Tahap I</p>
                </li>
                <li class="flex gap-3 border-t border-slate-50 pt-4">
                    <div class="bg-emerald-100 text-emerald-700 w-12 h-12 flex flex-col items-center justify-center rounded shrink-0 font-bold">
                        <span class="text-xs">15</span>
                        <span class="text-[10px] uppercase">Feb</span>
                    </div>
                    <p class="text-xs font-medium leading-tight text-slate-700 hover:text-emerald-700 cursor-pointer transition">Wisuda Tahfidz Juz 30 & 29</p>
                </li>
            </ul>
        </div>

        <div class="bg-gradient-to-br from-emerald-50 to-white border border-emerald-200 rounded-2xl p-5 shadow-sm">
            <h3 class="font-bold text-emerald-900 border-b border-emerald-100 pb-2 mb-4 flex items-center gap-2 uppercase text-[10px] tracking-widest">
                <i class="fa-solid fa-lightbulb text-yellow-500"></i> Smart Insight
            </h3>
            <div class="p-3 bg-white rounded-xl border border-emerald-50 shadow-sm">
                <p class="text-[9px] text-slate-400 uppercase font-bold mb-1">Analisis Pola</p>
                <p class="text-xs leading-tight text-slate-700">
                    Santri dengan kehadiran <strong>Tahajud > 90%</strong> memiliki peluang <strong>85%</strong> lebih lancar dalam setoran hafalan surah panjang.
                </p>
            </div>
        </div>

        <div class="bg-emerald-900 text-white rounded-2xl p-5 shadow-lg relative overflow-hidden group">
            <div class="relative z-10">
                <h3 class="font-bold mb-3 text-sm">Layanan Aduan Wali</h3>
                <p class="text-[11px] text-emerald-200 mb-4 leading-relaxed">Sampaikan masukan terkait pelayanan asrama di sini.</p>
                <a href="#" class="block text-center bg-yellow-400 text-emerald-950 py-2 rounded-xl font-bold text-xs hover:bg-yellow-300 transition">
                    Buat Laporan Baru
                </a>
            </div>
            <i class="fa-solid fa-comments absolute -right-4 -bottom-4 text-emerald-800 text-6xl group-hover:scale-110 transition"></i>
        </div>
    </div>

</div>
@endsection
