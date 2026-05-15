@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto py-8 px-4">
        <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">RIWAYAT HAFALAN</h1>
                <p class="text-sm text-gray-500">Log aktivitas harian santri Pondok Pesantren Daarul Hikmah.</p>
            </div>

            <!-- Filter Bar -->
            <form action="{{ route('admin.tahfidz.riwayat') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <div class="relative">
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                        class="block w-full pl-3 pr-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                </div>

                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIS..."
                        class="block w-full pl-10 pr-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                </div>

                <button type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition duration-200">
                    FILTER
                </button>

                @if (request('tanggal') || request('search'))
                    <a href="{{ route('admin.tahfidz.riwayat') }}" class="text-xs text-red-500 hover:underline">Reset
                        Filter</a>
                @endif
            </form>
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">

            <div class="overflow-x-auto">
                <table class="w-full text-sm">

                    <!-- HEADER -->
                    <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3 text-left">Waktu</th>
                            <th class="px-5 py-3 text-left">Santri</th>
                            <th class="px-5 py-3 text-left">Hafalan</th>
                            <th class="px-5 py-3 text-center">Nilai</th>
                            <th class="px-5 py-3 text-left">Catatan</th>
                            <th class="px-5 py-3 text-left">Diinput oleh</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <!-- BODY -->
                    <tbody class="divide-y divide-slate-100">

                        @forelse ($riwayat as $item)
                            <tr class="hover:bg-slate-50 transition">

                                <!-- WAKTU -->
                                <td class="px-5 py-4">
                                    <p class="text-sm font-medium text-slate-700">
                                        {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
                                    </p>
                                    <p class="text-xs text-emerald-600">
                                        {{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }}
                                    </p>
                                </td>

                                <!-- SANTRI -->
                                <td class="px-5 py-4">
                                    <p class="text-sm font-semibold text-slate-800">
                                        {{ $item->santri->namaLengkap }}
                                    </p>
                                    <p class="text-xs text-slate-400">
                                        {{ $item->santri->nis }}
                                    </p>
                                </td>

                                <!-- HAFALAN -->
                                <td class="px-5 py-4">
                                    <p class="text-sm font-medium text-emerald-700">
                                        {{ $item->surah->nama_surah }}
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        Ayat {{ $item->ayat_mulai }} - {{ $item->ayat_akhir }}
                                    </p>
                                </td>

                                <!-- PREDIKAT -->
                                <td class="px-5 py-4 text-center">
                                    @php
                                        $map = [
                                            'A' => 'text-emerald-600 bg-emerald-50',
                                            'B' => 'text-blue-600 bg-blue-50',
                                            'C' => 'text-orange-600 bg-orange-50',
                                            'D' => 'text-red-600 bg-red-50',
                                        ];

                                        $style = $map[$item->predikat] ?? 'text-slate-500 bg-slate-100';
                                    @endphp

                                    <span
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg font-bold text-sm {{ $style }}">
                                        {{ $item->predikat }}
                                    </span>
                                </td>

                                <!-- CATATAN -->
                                <td class="px-5 py-4 text-xs text-slate-500">
                                    {{ $item->catatan ? Str::limit($item->catatan, 40) : '-' }}
                                </td>

                                {{-- PENGINPUT --}}
                                <td class="px-6 py-4">
                                    <div class="text-sm font-bold text-gray-700">
                                        {{ $item->penginput->name ?? 'Sistem' }}
                                    </div>
                                </td>

                                <!-- AKSI -->
                                <td class="px-5 py-4">
                                    <div class="flex justify-end items-center">
                                        <form action="{{ route('admin.riwayat.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus data ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                class="w-8 h-8 flex items-center justify-center rounded-lg
                       text-slate-400 hover:text-red-600 hover:bg-red-50
                       transition">
                                                <i class="fa-solid fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-sm text-slate-400">
                                    Tidak ada riwayat hafalan
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>

        <!-- Pagination Links -->
        <div class="p-4 bg-gray-50 border-t border-gray-100">
            {{ $riwayat->appends(request()->query())->links() }}
        </div>
    </div>
    </div>
@endsection
