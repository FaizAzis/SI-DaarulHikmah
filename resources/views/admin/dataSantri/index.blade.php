@extends('layouts.app')

@section('title', 'Manajemen Data Santri - Daarul Hikmah')

@section('content')
    {{-- Satu pembungkus utama untuk semua logika Alpine.js --}}
    <div x-data="{ showModal: false, showImportModal: false }" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="space-y-6">
            <!-- Header & Action -->
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <!-- Title -->
                <div>
                    <h2 class="text-2xl font-bold text-[#0b5c3d]">
                        Manajemen Data Santri
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Kelola biodata, angkatan, dan status aktif santri Daarul Hikmah.
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">

                    <!-- Import -->
                    <button @click="showImportModal = true" type="button"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-100 text-emerald-700 font-semibold text-sm hover:bg-emerald-200 transition">
                        <i class="fa-solid fa-file-import"></i>
                        Impor CSV
                    </button>

                    <!-- Tambah -->
                    <button @click="showModal = true" type="button"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#0b5c3d] hover:bg-[#08452e] text-white font-semibold text-sm shadow-sm transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                            </path>
                        </svg>

                        Tambah Santri
                    </button>

                </div>

            </div>



            <!-- Filter Bar -->
            <form action="{{ route('admin.dataSantri') }}" method="GET"
                class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row gap-4 items-center justify-between">
                <div class="relative w-full md:w-96">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari NIS atau Nama..."
                        class="block w-full pl-10 pr-3 py-2 border border-gray-200 rounded-xl focus:ring-green-500 focus:border-green-500 text-sm">
                </div>

                <div class="flex gap-2 w-full md:w-auto">
                    <select name="angkatan" class="text-sm border-gray-200 rounded-xl focus:ring-green-500 w-full md:w-44">
                        <option value="">Semua Angkatan</option>
                        @foreach ($list_angkatan as $tahun)
                            <option value="{{ $tahun }}" {{ request('angkatan') == $tahun ? 'selected' : '' }}>
                                Angkatan {{ $tahun }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit"
                        class="bg-[#0b5c3d] text-white px-6 py-2 rounded-xl text-sm font-semibold hover:bg-[#08452e] transition">
                        Filter
                    </button>

                    @if (request()->anyFilled(['search', 'angkatan']))
                        <a href="{{ route('admin.dataSantri') }}"
                            class="bg-gray-100 text-gray-600 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-gray-200 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <!-- Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 text-gray-400 text-xs font-bold uppercase tracking-widest">
                            <tr>
                                <th class="px-6 py-4">Santri</th>
                                <th class="px-6 py-4">NIS & Gender</th>
                                <th class="px-6 py-4">Kelas / Angkatan</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Wali Santri</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($santris as $s)
                                <tr class="hover:bg-green-50/50 transition duration-150">

                                    <!-- Santri -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($s->namaLengkap) }}&background=0b5c3d&color=fff"
                                                class="w-10 h-10 rounded-full">

                                            <div>
                                                <div class="text-sm font-bold text-gray-800">
                                                    {{ $s->namaLengkap }}
                                                </div>

                                                <div class="text-[11px] text-gray-400 uppercase">
                                                    {{ $s->tempatLahir }},
                                                    {{ \Carbon\Carbon::parse($s->tanggalLahir)->format('d/m/Y') }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- NIS -->
                                    <td class="px-6 py-4 text-sm font-mono text-gray-700">
                                        {{ $s->nis }}

                                        <div
                                            class="text-[10px] font-bold uppercase
                                {{ $s->jenisKelamin == 'L' ? 'text-blue-500' : 'text-pink-500' }}">
                                            {{ $s->jenisKelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        </div>
                                    </td>

                                    <!-- Kelas -->
                                    <td class="px-6 py-4 text-sm">
                                        <div class="font-semibold text-gray-700">
                                            Kelas {{ $s->kelas }}
                                        </div>

                                        <div class="text-xs text-gray-500 italic">
                                            Angkatan {{ $s->angkatan }}
                                        </div>
                                    </td>

                                    <!-- Kolom Wali Santri -->
                                    <td class="px-6 py-4">
                                        @if ($s->waliSantri)
                                            <div class="flex items-center gap-2">
                                                <div
                                                    class="w-7 h-7 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600 text-[10px]">
                                                    <i class="fa-solid fa-user-check"></i>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-semibold text-gray-700">
                                                        {{ $s->waliSantri->name }}
                                                    </div>
                                                    <div class="text-[10px] text-gray-400">
                                                        {{ $s->waliSantri->email }}
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="flex items-center gap-2 text-gray-300">
                                                <i class="fa-solid fa-circle-exclamation text-xs"></i>
                                                <span class="text-xs italic">Belum ditautkan</span>
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase
                                {{ $s->statusSantri == 'aktif' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">

                                            @if ($s->statusSantri == 'aktif')
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                            @endif

                                            {{ $s->statusSantri }}
                                        </span>
                                    </td>

                                    <!-- Aksi -->
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end items-center gap-2">

                                            <!-- Edit -->
                                            <a href="{{ route('admin.dataSantri.edit', $s->id) }}"
                                                class="p-2 text-gray-400 hover:text-[#0b5c3d] hover:bg-green-50 rounded-xl transition-all duration-200"
                                                title="Edit Data">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931ZM19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                                </svg>
                                            </a>

                                            <!-- Hapus -->
                                            <form action="{{ route('admin.dataSantri.destroy', $s->id) }}" method="POST"
                                                class="inline"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data santri ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all duration-200"
                                                    title="Hapus Data">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0115.916 21.75H8.084A2.25 2.25 0 015.84 19.673L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                    </svg>
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">
                                        Tidak ditemukan data.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>


                <!-- Pagination -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                    {{ $santris->appends(request()->query())->links() }}
                </div>
            </div>
        </div>

        <!-- MODAL FORM (PENTING: Harus tetap di dalam x-data pembungkus utama) -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------->
        <!-- MODAL FORM -->
        <template x-teleport="body">
            <div x-show="showModal" x-cloak class="fixed inset-0 z-[99] flex items-center justify-center overflow-hidden"
                role="dialog" aria-modal="true">

                <!-- Overlay -->
                <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="showModal = false"
                    class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

                <!-- Konten Modal -->
                <div x-show="showModal" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="relative bg-white rounded-[2rem] shadow-2xl max-w-2xl w-full mx-4 overflow-hidden border border-gray-100 z-[100]">

                    <form action="{{ route('admin.dataSantri.store') }}" method="POST">
                        @csrf
                        <!-- Header -->
                        <div class="px-8 pt-8 pb-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="text-2xl font-extrabold text-gray-900">Registrasi Santri Baru</h3>
                                    <p class="text-sm text-gray-500 mt-1">Silakan lengkapi formulir di bawah ini dengan
                                        data yang benar.</p>
                                </div>
                                <button type="button" @click="showModal = false"
                                    class="text-gray-400 hover:text-gray-600 transition">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Body (Scrollable) -->
                        <div class="px-8 py-4 space-y-5 max-h-[70vh] overflow-y-auto custom-scrollbar">

                            <!-- Nama Lengkap -->
                            <div class="space-y-1">
                                <label class="text-xs font-bold text-[#0b5c3d] uppercase tracking-wider">Nama
                                    Lengkap</label>
                                <input type="text" name="namaLengkap" required placeholder="Masukkan nama lengkap"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#0b5c3d] focus:border-transparent transition">
                            </div>

                            <!-- Baris 1: NIS, Kelas, Angkatan -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="space-y-1">
                                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">NIS</label>
                                    <input type="text" name="nis" required placeholder="Contoh: 2024001"
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#0b5c3d]">
                                </div>
                                <div class="space-y-1">
                                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Kelas</label>
                                    <input type="text" name="kelas" required placeholder="Misal: 7A"
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#0b5c3d]">
                                </div>
                                <div class="space-y-1">
                                    <label
                                        class="text-xs font-bold text-gray-500 uppercase tracking-wider">Angkatan</label>
                                    <input type="number" name="angkatan" required placeholder="2024"
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#0b5c3d]">
                                </div>
                            </div>

                            <!-- Baris 2: Gender & Tahun Masuk -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-1">
                                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Jenis
                                        Kelamin</label>
                                    <select name="jenisKelamin" required
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#0b5c3d]">
                                        <option value="">Pilih Gender</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Tahun
                                        Masuk</label>
                                    <input type="number" name="tahunMasuk" required placeholder="Tahun mulai masuk"
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#0b5c3d]">
                                </div>
                            </div>

                            <!-- Baris 3: Tempat & Tanggal Lahir -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-1">
                                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Tempat
                                        Lahir</label>
                                    <input type="text" name="tempatLahir" required placeholder="Kota kelahiran"
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#0b5c3d]">
                                </div>
                                <div class="space-y-1">
                                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal
                                        Lahir</label>
                                    <input type="date" name="tanggalLahir" required
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#0b5c3d]">
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div class="space-y-1">
                                <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Alamat
                                    Lengkap</label>
                                <textarea name="alamat" rows="2" placeholder="Alamat lengkap tempat tinggal"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#0b5c3d]"></textarea>
                            </div>

                            <!-- Status Santri (Hidden atau Disabled jika default aktif) -->
                            <div class="space-y-1">
                                <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Status
                                    Santri</label>
                                <select name="statusSantri"
                                    class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-2xl pointer-events-none">
                                    <option value="aktif" selected>Aktif (Default)</option>
                                    <option value="tidak aktif">Tidak Aktif</option>
                                </select>
                                <p class="text-[10px] text-gray-400 font-medium">* Status otomatis diset 'aktif' untuk
                                    pendaftaran baru.</p>
                            </div>
                        </div>

                        <!-- Footer Action -->
                        <div class="px-8 py-6 bg-gray-50 flex flex-col md:flex-row justify-end gap-3">
                            <button type="button" @click="showModal = false"
                                class="px-6 py-3 text-sm font-bold text-gray-500 hover:text-gray-700 transition order-2 md:order-1">
                                Batalkan
                            </button>
                            <button type="submit"
                                class="px-10 py-3 text-sm font-bold text-white bg-[#0b5c3d] rounded-2xl hover:bg-[#08452e] transition shadow-lg shadow-green-900/20 order-1 md:order-2">
                                Simpan Data Santri
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </template>

        <!-- Modal Import CSV -->
        <div x-show="showImportModal" x-cloak x-transition
            class="fixed inset-0 z-[60] flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">

            <!-- Card -->
            <div @click.away="showImportModal = false"
                class="w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden">

                <!-- Header -->
                <div class="px-6 pt-6 pb-4 border-b border-gray-100">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-xl font-bold text-slate-800">
                                Impor Data Santri
                            </h3>

                            <p class="text-xs text-slate-500 mt-1">
                                Pastikan file CSV memiliki header:
                                <span class="font-semibold">nama, nis, kelas</span>
                            </p>
                        </div>

                        <button type="button" @click="showImportModal = false"
                            class="w-9 h-9 rounded-xl hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition flex items-center justify-center">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>

                <!-- Form -->
                <form action="{{ route('admin.dataSantri.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="p-6 space-y-5">

                        <!-- Upload Area -->
                        <div
                            class="border-2 border-dashed border-slate-200 rounded-2xl p-6 text-center hover:border-emerald-500 transition">

                            <input type="file" name="file_csv" id="csv_upload" accept=".csv" class="hidden"
                                onchange="updateFileName(this)">

                            <label for="csv_upload" class="cursor-pointer block">

                                <i class="fa-solid fa-cloud-arrow-up text-3xl text-emerald-600 mb-3"></i>

                                <span id="file-label-text" class="block text-sm font-bold text-slate-700">
                                    Pilih file CSV
                                </span>

                                <span class="block text-xs text-slate-400 mt-1">
                                    Klik untuk memilih file
                                </span>

                            </label>
                        </div>

                        <!-- Action -->
                        <div class="flex gap-3 pt-2">

                            <button type="button" @click="showImportModal = false"
                                class="flex-1 h-11 rounded-2xl border border-gray-200 text-gray-500 font-semibold hover:bg-gray-50 transition">
                                Batal
                            </button>

                            <button type="submit"
                                class="flex-1 h-11 rounded-2xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition shadow-lg shadow-emerald-200">
                                Proses Impor
                            </button>

                        </div>

                    </div>
                </form>
            </div>
        </div>

        <!-- Script -->
        <script>
            function updateFileName(input) {
                const label = document.getElementById('file-label-text');

                if (input.files.length > 0) {
                    label.innerText = 'Terpilih: ' + input.files[0].name;
                    label.classList.add('text-emerald-600');
                } else {
                    label.innerText = 'Pilih file CSV';
                    label.classList.remove('text-emerald-600');
                }
            }
        </script>
    </div>

    </div> {{-- Penutup x-data Utama --}}

    <!-- Toast Success -->
    <div x-data="{ show: false, message: '' }" x-init="@if (session('success')) message = '{{ session('success') }}';
            show = true;
            setTimeout(() => show = false, 3500); @endif" x-show="show" x-cloak
        x-transition:enter="transform ease-out duration-300" x-transition:enter-start="translate-y-4 opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100" x-transition:leave="transform ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed top-5 right-5 z-[9999] w-full max-w-sm px-4">
        <div class="bg-white border border-emerald-100 shadow-2xl rounded-2xl overflow-hidden">

            <div class="flex items-start gap-3 p-4">

                <!-- Icon -->
                <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd">
                        </path>
                    </svg>
                </div>

                <!-- Content -->
                <div class="flex-1">
                    <h4 class="text-sm font-bold text-gray-800">
                        Berhasil
                    </h4>

                    <p class="text-sm text-gray-600 mt-1" x-text="message"></p>
                </div>

                <!-- Close -->
                <button @click="show = false" class="text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

            </div>

            <!-- Progress -->
            <div class="h-1 bg-emerald-100">
                <div x-show="show" x-init="$nextTick(() => $el.style.width = '0%')"
                    class="h-1 bg-emerald-500 transition-all duration-[3500ms] ease-linear w-full"></div>
            </div>

        </div>
    </div>



    <style>
        [x-cloak] {
            display: none !important;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e5e7eb;
            border-radius: 10px;
        }
    </style>
@endsection
