@extends('layouts.app')

@section('title', 'Edit Data Santri - Daarul Hikmah')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('admin.dataSantri') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-[#0b5c3d] hover:text-[#09482f] transition mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Data Santri
        </a>

        <h1 class="text-3xl font-bold text-gray-900">
            Edit Data Santri
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Perbarui biodata, status, dan hubungan wali santri.
        </p>
    </div>

    <!-- Card -->
    <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">

        <form action="{{ route('admin.dataSantri.update', $santri->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="p-6 sm:p-8 space-y-8">

                <!-- Profil -->
                <div class="flex items-center gap-4 p-5 rounded-2xl bg-green-50 border border-green-100">
                    <img
                        src="https://ui-avatars.com/api/?name={{ urlencode($santri->namaLengkap) }}&background=0b5c3d&color=fff"
                        class="w-14 h-14 rounded-full">

                    <div>
                        <h2 class="font-bold text-gray-800 text-lg">
                            {{ $santri->namaLengkap }}
                        </h2>

                        <p class="text-sm text-gray-500">
                            NIS: {{ $santri->nis }}
                        </p>
                    </div>
                </div>

                <!-- Informasi Utama -->
                <section>
                    <h3 class="text-base font-bold text-gray-800 mb-5">
                        Informasi Utama
                    </h3>

                    <div class="space-y-5">

                        <!-- Nama -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                name="namaLengkap"
                                value="{{ old('namaLengkap', $santri->namaLengkap) }}"
                                class="w-full h-12 px-4 rounded-xl border border-gray-300 focus:ring-4 focus:ring-green-100 focus:border-[#0b5c3d]"
                                required>
                        </div>

                        <!-- NIS Kelas Angkatan -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    NIS
                                </label>

                                <input type="text"
                                    name="nis"
                                    value="{{ old('nis', $santri->nis) }}"
                                    class="w-full h-12 px-4 rounded-xl border border-gray-300 focus:ring-4 focus:ring-green-100 focus:border-[#0b5c3d]"
                                    required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Kelas
                                </label>

                                <input type="text"
                                    name="kelas"
                                    value="{{ old('kelas', $santri->kelas) }}"
                                    class="w-full h-12 px-4 rounded-xl border border-gray-300 focus:ring-4 focus:ring-green-100 focus:border-[#0b5c3d]"
                                    required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Angkatan
                                </label>

                                <input type="number"
                                    name="angkatan"
                                    value="{{ old('angkatan', $santri->angkatan) }}"
                                    class="w-full h-12 px-4 rounded-xl border border-gray-300 focus:ring-4 focus:ring-green-100 focus:border-[#0b5c3d]"
                                    required>
                            </div>

                        </div>

                    </div>
                </section>

                <!-- Detail -->
                <section>
                    <h3 class="text-base font-bold text-gray-800 mb-5">
                        Detail Santri
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <!-- Gender -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Jenis Kelamin
                            </label>

                            <select name="jenisKelamin"
                                class="w-full h-12 px-4 rounded-xl border border-gray-300 focus:ring-4 focus:ring-green-100 focus:border-[#0b5c3d]">

                                <option value="L" {{ $santri->jenisKelamin == 'L' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="P" {{ $santri->jenisKelamin == 'P' ? 'selected' : '' }}>
                                    Perempuan
                                </option>

                            </select>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Status Santri
                            </label>

                            <select name="statusSantri"
                                class="w-full h-12 px-4 rounded-xl border border-gray-300 focus:ring-4 focus:ring-green-100 focus:border-[#0b5c3d]">

                                <option value="aktif" {{ $santri->statusSantri == 'aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>

                                <option value="tidak aktif" {{ $santri->statusSantri == 'tidak aktif' ? 'selected' : '' }}>
                                    Tidak Aktif
                                </option>

                                <option value="alumni" {{ $santri->statusSantri == 'alumni' ? 'selected' : '' }}>
                                    Alumni
                                </option>

                            </select>
                        </div>

                        <!-- Wali -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Tautkan Wali Santri
                            </label>

                            <select name="user_id"
                                class="w-full h-12 px-4 rounded-xl border border-gray-300 focus:ring-4 focus:ring-green-100 focus:border-[#0b5c3d]">

                                <option value="">
                                    -- Pilih Akun Wali --
                                </option>

                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ $santri->user_id == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- Alamat -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Alamat
                            </label>

                            <textarea name="alamat"
                                rows="4"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 resize-none focus:ring-4 focus:ring-green-100 focus:border-[#0b5c3d]">{{ old('alamat', $santri->alamat) }}</textarea>
                        </div>

                    </div>
                </section>

            </div>

            <!-- Footer -->
            <div class="px-6 sm:px-8 py-5 border-t border-gray-100 bg-gray-50 flex flex-col sm:flex-row gap-3 sm:justify-end">

                <button type="reset"
                    class="h-11 px-6 rounded-xl border border-gray-300 text-sm font-semibold text-gray-700 hover:bg-white transition">
                    Reset
                </button>

                <button type="submit"
                    class="h-11 px-8 rounded-xl bg-[#0b5c3d] text-white text-sm font-bold hover:bg-[#09482f] transition">
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>
</div>
@endsection
