@extends('layouts.app')

@section('content')
<div x-data="{ showImport: false }" class="max-w-6xl mx-auto py-8 px-4">

    <!-- HEADER -->
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-black text-gray-800 uppercase tracking-tight">
                RIWAYAT HAFALAN
            </h1>

            <p class="text-xs text-gray-400 font-bold tracking-widest mt-1">
                Log aktivitas harian santri Pondok Pesantren Daarul Hikmah.
            </p>
        </div>

        <div class="flex flex-wrap items-center md:justify-end gap-3 flex-1">

            <!-- FILTER -->
            <form action="{{ route('admin.tahfidz.riwayat') }}" method="GET"
                class="flex flex-wrap items-center gap-3">

                <!-- TANGGAL -->
                <div class="relative">
                    <input type="date"
                        name="tanggal"
                        value="{{ request('tanggal') }}"
                        class="block w-full px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-transparent shadow-sm font-medium text-gray-700 transition">
                </div>

                <!-- SEARCH -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                            </path>
                        </svg>
                    </div>

                    <input type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama atau NIS..."
                        class="block w-full pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-transparent shadow-sm font-medium transition">
                </div>

                <!-- BUTTON FILTER -->
                <button type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition duration-200 shadow-md shadow-emerald-100">
                    FILTER
                </button>

                <!-- RESET -->
                @if (request('tanggal') || request('search'))
                    <a href="{{ route('admin.tahfidz.riwayat') }}"
                        class="text-xs text-red-500 font-bold hover:underline transition">
                        Reset
                    </a>
                @endif
            </form>

            <!-- IMPORT BUTTON -->
            <button
                type="button"
                @click="showImport = true"
                class="inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-700 px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition duration-200 shadow-sm">

                <i class="fa-solid fa-file-import mr-2 text-slate-500"></i>
                Import CSV
            </button>

            <!-- TAMBAH -->
            <a href="{{ route('admin.tahfidz') }}"
                class="inline-flex items-center justify-center bg-slate-800 hover:bg-slate-900 text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition duration-200 shadow-md shadow-slate-200 group">

                <i class="fa-solid fa-plus mr-2 text-[10px] group-hover:scale-110 transition-transform"></i>
                Tambah Setoran
            </a>

        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm">

    <div class="overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase tracking-wider font-bold">
                <tr>
                    <th class="px-5 py-3 text-left">Waktu</th>
                    <th class="px-5 py-3 text-left">Santri</th>
                    <th class="px-5 py-3 text-left">Hafalan</th>
                    <th class="px-5 py-3 text-left">Tipe</th> {{-- Kolom Baru --}}
                    <th class="px-5 py-3 text-center">Nilai</th>
                    <th class="px-5 py-3 text-left">Catatan</th>
                    <th class="px-5 py-3 text-left">Diinput oleh</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($riwayat as $item)

                    <tr class="hover:bg-slate-50/80 transition">

                        <td class="px-5 py-4">
                            <p class="text-sm font-medium text-slate-700">
                                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
                            </p>

                            <p class="text-xs text-emerald-600 font-medium mt-0.5">
                                {{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }}
                            </p>
                        </td>

                        <td class="px-5 py-4">
                            <p class="text-sm font-bold text-slate-800">
                                {{ $item->santri->namaLengkap }}
                            </p>

                            <p class="text-xs text-slate-400 font-mono mt-0.5">
                                {{ $item->santri->nis }}
                            </p>
                        </td>

                        <td class="px-5 py-4">
                            <p class="text-sm font-bold text-emerald-700">
                                {{ $item->surah->nama_surah }}
                            </p>

                            <p class="text-xs text-slate-500 font-medium mt-0.5">
                                Ayat {{ $item->ayat_mulai }} - {{ $item->ayat_akhir }}
                            </p>
                        </td>

                        <td class="px-5 py-4">
                            @if($item->tipe_setoran === 'ziyadah')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-black uppercase tracking-wider bg-purple-50 text-purple-700 border border-purple-100">
                                    Ziyadah
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-black uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-100">
                                    Murojaah
                                </span>
                            @endif
                        </td>

                        <td class="px-5 py-4 text-center">

                            @php
                                $map = [
                                    'A' => 'text-emerald-600 bg-emerald-50 border-emerald-100',
                                    'B' => 'text-blue-600 bg-blue-50 border-blue-100',
                                    'C' => 'text-orange-600 bg-orange-50 border-orange-100',
                                    'D' => 'text-red-600 bg-red-50 border-red-100',
                                ];

                                $style = $map[$item->predikat] ?? 'text-slate-500 bg-slate-100 border-slate-200';
                            @endphp

                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl font-black text-sm border {{ $style }}">
                                {{ $item->predikat }}
                            </span>
                        </td>

                        <td class="px-5 py-4 text-xs font-medium text-slate-500 max-w-[150px] truncate">
                            {{ $item->catatan ? Str::limit($item->catatan, 40) : '-' }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-slate-700">
                                {{ $item->penginput->name ?? 'Sistem' }}
                            </div>
                        </td>

                        <td class="px-5 py-4">

                            <div class="flex justify-end items-center">

                                <form action="{{ route('admin.riwayat.destroy', $item->id) }}" {{-- Penyesuaian nama rute destroy --}}
                                    method="POST"
                                    onsubmit="return confirm('Hapus data riwayat ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" {{-- Berubah jadi 8 karena kolom bertambah --}}
                            class="py-16 text-center text-xs font-black text-slate-400 uppercase tracking-widest bg-slate-50/50">
                            Tidak ada riwayat hafalan ditemukan
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="p-4 bg-slate-50 border-t border-slate-100">
        {{ $riwayat->appends(request()->query())->links() }}
    </div>

</div>

    <!-- MODAL IMPORT -->
    <div
        x-show="showImport"
        x-transition.opacity
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">

        <div
            @click.away="showImport = false"
            class="relative bg-white w-full max-w-md rounded-[32px] shadow-2xl p-6 sm:p-8">

            <!-- CLOSE -->
            <button
                @click="showImport = false"
                class="absolute top-5 right-5 w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition">

                <i class="fa-solid fa-xmark"></i>
            </button>

            <!-- HEADER -->
            <div class="mb-6">
                <h3 class="text-xl font-bold text-slate-800 uppercase tracking-tight">
                    Import Riwayat Tahfidz
                </h3>

                <p class="text-sm text-slate-400 mt-1 leading-relaxed">
                    Upload berkas log harian setoran santri secara massal ke database.
                </p>
            </div>

            <!-- FORM -->
            <form
                action="{{ route('admin.tahfidz.import') }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-6"
                x-data="{ fileTahfidzName: '' }">

                @csrf

                <!-- FILE -->
                <div class="relative group">

                    <input
                        type="file"
                        name="file_tahfidz"
                        id="file_tahfidz"
                        class="hidden"
                        required
                        @change="fileTahfidzName = $event.target.files[0].name">

                    <label
                        for="file_tahfidz"
                        class="flex flex-col items-center justify-center border-2 border-dashed border-slate-200 rounded-[32px] p-10 cursor-pointer transition-all duration-300 hover:border-emerald-400 hover:bg-emerald-50/30">

                        <div class="w-16 h-16 rounded-[20px] bg-slate-50 flex items-center justify-center mb-4 transition-all group-hover:bg-emerald-100 group-hover:rotate-6">
                            <i class="fa-solid fa-file-excel text-2xl text-slate-300 group-hover:text-emerald-600"></i>
                        </div>

                        <template x-if="!fileTahfidzName">
                            <div class="text-center">
                                <p class="text-sm font-black text-slate-700 uppercase tracking-wide">
                                    Pilih Berkas Berformat .CSV
                                </p>

                                <p class="text-[9px] text-slate-400 font-bold mt-2 uppercase tracking-[0.1em]">
                                    Header: nis, surah, ayat, nilai, catatan
                                </p>
                            </div>
                        </template>

                        <template x-if="fileTahfidzName">
                            <div class="text-center">
                                <p class="text-[9px] font-black text-emerald-600 uppercase mb-1">
                                    File Siap di-Upload:
                                </p>

                                <p class="text-sm font-bold text-slate-800 break-all px-4"
                                    x-text="fileTahfidzName">
                                </p>
                            </div>
                        </template>

                    </label>

                </div>

                <!-- ACTION -->
                <div class="flex flex-col gap-3">

                    <button
                        type="submit"
                        :disabled="!fileTahfidzName"
                        class="w-full py-4 rounded-2xl bg-emerald-600 text-white text-xs font-black uppercase tracking-[0.2em] shadow-lg shadow-emerald-100 hover:bg-emerald-700 transition">

                        Proses Import Riwayat
                    </button>

                    <a href="{{ asset('templates/template_user.csv') }}"
                        class="text-center text-[10px] font-black text-slate-400 hover:text-emerald-600 uppercase tracking-widest py-1">

                        Unduh Skema Struktur CSV
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- ALPINE JS -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection
