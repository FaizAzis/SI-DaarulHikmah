@extends('layouts.app')

@section('content')
    <div class="p-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-slate-800">Smart Insights: Klasifikasi Performa</h1>
            <p class="text-sm text-slate-500">Analisis otomatis berbasis tren setoran hafalan 30 hari terakhir.</p>
        </div>

        <div class="flex items-center gap-3">
            <h1 class="text-2xl font-bold text-slate-800">Smart Insights</h1>
            <button onclick="openModal()"
                class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center hover:bg-emerald-200 transition">
                <i class="fa-solid fa-circle-info"></i>
            </button>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-[32px] border border-slate-100 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">On Track</p>
                        <p class="text-2xl font-black text-slate-800">{{ $countOnTrack }} <span
                                class="text-sm font-medium text-slate-400">Santri</span></p>
                    </div>
                </div>
            </div>
            {{-- Card Warning & Critical (serupa dengan warna orange/red) --}}
        </div>

        <!-- Table Klasifikasi -->
        <div class="bg-white rounded-[40px] border border-slate-100 shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-400 text-[10px] font-bold uppercase tracking-widest">
                    <tr>
                        <th class="px-8 py-5">Santri</th>
                        <th class="px-8 py-5">Tren Setoran (30 Hari)</th>
                        <th class="px-8 py-5">Prediksi Status</th>
                        <th class="px-8 py-5">Rekomendasi Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach ($insightData as $data)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-8 py-6">
                                <div class="font-bold text-slate-800 text-sm">{{ $data['nama'] }}</div>
                                <div class="text-[10px] text-slate-400">Kelas: {{ $data['kelas'] }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-xs font-medium text-slate-600">
                                    {{ $data['current_freq'] }}x setoran <span class="text-slate-400">vs</span>
                                    {{ $data['avg_freq'] }}x (rata-rata)
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                @if ($data['status'] == 'Critical')
                                    <span
                                        class="px-3 py-1 bg-red-50 text-red-600 rounded-full text-[10px] font-black uppercase tracking-tighter animate-pulse">Critical</span>
                                @elseif($data['status'] == 'Warning')
                                    <span
                                        class="px-3 py-1 bg-orange-50 text-orange-600 rounded-full text-[10px] font-black uppercase tracking-tighter">Warning</span>
                                @else
                                    <span
                                        class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-[10px] font-black uppercase tracking-tighter">On
                                        Track</span>
                                @endif
                            </td>
                            <td class="px-8 py-6 text-xs text-slate-500 italic">
                                {{ $data['recommendation'] }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Main Modal Container -->
    <div id="infoModal" class="fixed inset-0 z-[99] hidden items-center justify-center px-6">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeModal()"></div>

        <!-- Modal Content -->
        <div class="bg-white rounded-[40px] w-full max-w-lg relative z-10 overflow-hidden shadow-2xl">
            <div class="p-8">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-slate-800">Tentang Smart Insight</h3>
                        <p class="text-xs text-slate-400 mt-1 uppercase tracking-widest font-bold italic">Sistem Prediksi
                            Dini</p>
                    </div>
                    <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <div class="space-y-6">
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Fitur ini menggunakan teknik Data <b>Mining (Classification)</b> untuk menganalisis performa santri
                        berdasarkan rekaman data tahfidz.
                    </p>

                    <div class="space-y-4">
                        <div class="flex gap-4">
                            <div
                                class="w-10 h-10 shrink-0 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-sm font-bold">
                                1</div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-800 italic">Pengumpulan Data</h4>
                                <p class="text-xs text-slate-500 leading-relaxed">Sistem mengambil frekuensi setoran santri
                                    di bulan berjalan dan membandingkannya dengan rata-rata historis.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div
                                class="w-10 h-10 shrink-0 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-sm font-bold">
                                2</div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-800 italic">Klasifikasi Otomatis</h4>
                                <ul class="text-xs text-slate-500 space-y-1 mt-1">
                                    <li><strong class="text-emerald-600">On Track:</strong> Performa stabil/meningkat.</li>
                                    <li><strong class="text-orange-500">Warning:</strong> Setoran menurun di bawah 75%.</li>
                                    <li><strong class="text-red-500">Critical:</strong> Setoran turun drastis di bawah
                                        40%.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                        <p class="text-[10px] text-slate-400 font-medium leading-relaxed italic">
                            *Catatan: Klasifikasi ini adalah alat bantu deteksi dini. Keputusan tetap berada di tangan
                            pengasuh pondok berdasarkan kondisi riil santri.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openModal() {
            const modal = document.getElementById('infoModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            const modal = document.getElementById('infoModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endsection
