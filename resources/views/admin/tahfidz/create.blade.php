@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto py-8 px-4">
        <div class="mb-6 flex justify-between items-end">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 uppercase tracking-tight">Input Setoran Hafalan</h1>
                <p class="text-sm text-gray-500">Pondok Pesantren Daarul Hikmah — Unit Tahfidz Qur'an</p>
            </div>
            <div class="text-right hidden md:block">
                <span
                    class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full uppercase border border-emerald-100">Database:
                    Active</span>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
            <form action="{{ route('admin.tahfidz.store') }}" method="POST" class="p-6 space-y-5">
                @csrf

                <!-- Row 1: Identitas Santri & Tanggal -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Nama Santri</label>
                        <select name="santris_id" id="santris_id" required
                            class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block p-2.5 transition duration-150">
                            <option value="">Pilih Santri</option>
                            @foreach ($daftar_santri as $santris)
                                <option value="{{ $santris->id }}"
                                    {{ old('santris_id') == $santris->id ? 'selected' : '' }}>
                                    {{ $santris->namaLengkap }} ({{ $santris->nis }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Tanggal Setoran</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                            class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block p-2.5 transition duration-150">
                    </div>
                </div>

                <hr class="border-gray-50">

                <!-- Row 2: Materi Hafalan -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-1">
                        <label class="block text-[10px] font-black text-gray-500 uppercase tracking-widest mb-2">Pilih
                            Surah</label>
                        <div class="relative">
                            <select name="surah_id" id="surah_id" required
                                class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-3 transition duration-150 appearance-none">
                                <option value="">Cari Surah</option>
                                @foreach ($surah as $s)
                                    <option value="{{ $s->id }}" data-max="{{ $s->jumlah_ayat }}"
                                        data-nama="{{ $s->nama_surah }}" {{ old('surah_id') == $s->id ? 'selected' : '' }}>
                                        {{ $s->nama_surah }} ({{ $s->jumlah_ayat }} Ayat)
                                    </option>
                                @endforeach
                            </select>
                            <div
                                class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-400">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-500 uppercase tracking-widest mb-2">Mulai
                            Ayat</label>
                        <div class="relative">
                            <input type="number" name="ayat_mulai" id="ayat_mulai" value="{{ old('ayat_mulai') }}"
                                min="1" required placeholder="1"
                                class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-3 transition duration-150">
                            <div
                                class="absolute inset-y-0 right-0 flex items-center px-4 text-[10px] font-bold text-gray-400 uppercase">
                                Ayat
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-500 uppercase tracking-widest mb-2">Sampai
                            Ayat</label>
                        <div class="relative">
                            <input type="number" name="ayat_akhir" id="ayat_akhir" value="{{ old('ayat_akhir') }}"
                                min="1" required placeholder="Contoh: 10"
                                class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-3 transition duration-150">
                            <div id="badge_max"
                                class="absolute inset-y-0 right-0 flex items-center px-4 text-[10px] font-bold text-emerald-500 uppercase hidden">
                                Max: <span id="max_val" class="ml-1">0</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Row 3: Penilaian & Tipe -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <label
                            class="block text-xs font-bold text-gray-600 uppercase mb-3 text-center md:text-left">Predikat
                            (Kualitas)</label>
                        <div class="flex flex-wrap justify-center md:justify-start gap-4">
                            @foreach (['A' => 'Mumtaz', 'B' => 'Jayyid Jiddan', 'C' => 'Jayyid', 'D' => 'Maqbul'] as $key => $label)
                                <label class="flex items-center group cursor-pointer">
                                    <input type="radio" name="predikat" value="{{ $key }}"
                                        {{ old('predikat') == $key ? 'checked' : '' }}
                                        class="w-4 h-4 text-emerald-600 border-gray-300 focus:ring-emerald-500" required>
                                    <span
                                        class="ml-2 text-xs font-medium text-gray-700 group-hover:text-emerald-600 transition duration-150">
                                        {{ $label }} ({{ $key }})
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Tipe Setoran</label>
                        <select name="tipe_setoran" required
                            class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block p-2.5 transition duration-150">
                            <option value="ziyadah" {{ old('tipe_setoran') == 'ziyadah' ? 'selected' : '' }}>Ziyadah
                                (Setoran Baru)</option>
                            <option value="murojaah" {{ old('tipe_setoran') == 'murojaah' ? 'selected' : '' }}>Murojaah
                                (Mengulang)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Catatan Ustaz/Pembimbing</label>
                    <textarea name="catatan" rows="3" placeholder="Contoh: Perhatikan makhraj huruf 'Kha' dan hukum Ikhfa..."
                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block p-2.5 transition duration-150">{{ old('catatan') }}</textarea>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <p class="text-[10px] text-gray-400 italic font-medium">*Data akan langsung terhubung ke raport digital
                        santri.</p>
                    <button type="submit"
                        class="px-8 py-3 text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 font-bold uppercase text-xs tracking-wider shadow-lg shadow-emerald-200 transition duration-300 transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                        Konfirmasi & Simpan Hafalan
                    </button>
                </div>
            </form>
        </div>
    </div>


    @if (session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3500)" x-show="show"
            x-transition:enter="transform ease-out duration-300" x-transition:enter-start="translate-y-4 opacity-0"
            x-transition:enter-end="translate-y-0 opacity-100" x-transition:leave="transform ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0 translate-y-2"
            class="fixed top-5 right-5 z-50 w-full max-w-sm">
            <div class="bg-white border border-emerald-100 shadow-xl rounded-2xl overflow-hidden">
                <div class="flex items-start gap-3 p-4">

                    <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd">
                            </path>
                        </svg>
                    </div>

                    <div class="flex-1">
                        <h4 class="text-sm font-bold text-gray-800">
                            Berhasil
                        </h4>

                        <p class="text-sm text-gray-600 mt-1">
                            {{ session('success') }}
                        </p>
                    </div>

                    <button @click="show = false" class="text-gray-400 hover:text-gray-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                </div>

                <div class="h-1 bg-emerald-500"></div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const surahSelect = document.getElementById('surah_id');
                const ayatAkhir = document.getElementById('ayat_akhir');
                const badgeMax = document.getElementById('badge_max');
                const maxValText = document.getElementById('max_val');

                function updateMaxAyat() {
                    const selected = surahSelect.options[surahSelect.selectedIndex];
                    const max = selected.getAttribute('data-max');

                    if (max) {
                        ayatAkhir.setAttribute('max', max);
                        maxValText.innerText = max;
                        badgeMax.classList.remove('hidden');
                    } else {
                        badgeMax.classList.add('hidden');
                    }
                }

                surahSelect.addEventListener('change', updateMaxAyat);
                // Jalankan saat halaman load jika ada old value
                if (surahSelect.value) updateMaxAyat();
            });
        </script>
    @endif


@endsection
