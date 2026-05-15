@extends('layouts.app')

@section('content')
    <div class="p-4 sm:p-6" x-data="{
        openCreate: false,
        openEdit: false,
        showImport: false,
    
        currentUser: {
            id: '',
            name: '',
            email: '',
            role: ''
        }
    }">

        <div class="space-y-6">

            {{-- HEADER --}}
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                {{-- Title --}}
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">
                        Manajemen Akun
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Kelola akun pengguna, role akses, dan otoritas sistem pondok pesantren.
                    </p>
                </div>

                {{-- Actions --}}
                <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">

                    {{-- Import --}}
                    <button @click="showImport = true" type="button"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm transition">

                        <i class="fa-solid fa-file-import text-[13px]"></i>

                        Import CSV
                    </button>

                    {{-- Tambah --}}
                    <button @click="openCreate = true" type="button"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow-sm transition">

                        <i class="fa-solid fa-user-plus"></i>

                        Tambah User
                    </button>

                </div>

            </div>

            {{-- TABLE --}}
            <div class="bg-white rounded-[28px] border border-slate-100 shadow-sm overflow-hidden">

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[700px] text-left">

                        {{-- HEAD --}}
                        <thead class="bg-slate-50 border-b border-slate-100">

                            <tr>

                                <th class="px-6 py-5 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    Pengguna
                                </th>

                                <th class="px-6 py-5 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    Email
                                </th>

                                <th
                                    class="px-6 py-5 text-[11px] font-bold uppercase tracking-wider text-slate-400 text-center">
                                    Role
                                </th>

                                <th
                                    class="px-6 py-5 text-[11px] font-bold uppercase tracking-wider text-slate-400 text-right">
                                    Opsi
                                </th>

                            </tr>

                        </thead>

                        {{-- BODY --}}
                        <tbody class="divide-y divide-slate-100">

                            @foreach ($users as $user)
                                <tr class="hover:bg-emerald-50/40 transition">

                                    {{-- USER --}}
                                    <td class="px-6 py-4">

                                        <div class="flex items-center gap-4">

                                            <div
                                                class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-sm">

                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>

                                            <div>

                                                <p class="text-sm font-semibold text-slate-700">
                                                    {{ $user->name }}
                                                </p>

                                                <p class="text-xs text-slate-400">
                                                    User Sistem
                                                </p>

                                            </div>

                                        </div>

                                    </td>

                                    {{-- EMAIL --}}
                                    <td class="px-6 py-4 text-sm text-slate-500">
                                        {{ $user->email }}
                                    </td>

                                    {{-- ROLE --}}
                                    <td class="px-6 py-4 text-center">

                                        @foreach ($user->getRoleNames() as $role)
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-xl text-[10px] font-bold uppercase

                                            {{ $role == 'admin'
                                                ? 'bg-purple-100 text-purple-700'
                                                : ($role == 'ustadz'
                                                    ? 'bg-blue-100 text-blue-700'
                                                    : 'bg-orange-100 text-orange-700') }}">

                                                {{ $role }}

                                            </span>
                                        @endforeach

                                    </td>

                                    {{-- ACTION --}}
                                    <td class="px-6 py-4">

                                        <div class="flex justify-end gap-2">

                                            {{-- EDIT --}}
                                            <button
                                                @click="
                                                currentUser = {
                                                    id: '{{ $user->id }}',
                                                    name: '{{ $user->name }}',
                                                    email: '{{ $user->email }}',
                                                    role: '{{ $user->getRoleNames()->first() }}'
                                                };

                                                openEdit = true;
                                            "
                                                class="w-10 h-10 rounded-xl border border-slate-200 hover:border-emerald-200 hover:text-emerald-600 text-slate-400 flex items-center justify-center transition">

                                                <i class="fa-solid fa-pen-to-square text-xs"></i>

                                            </button>

                                            {{-- DELETE --}}
                                            <form action="{{ route('admin.accounts.destroy', $user->id) }}" method="POST"
                                                onsubmit="return confirm('Hapus akun ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="w-10 h-10 rounded-xl border border-slate-200 hover:border-red-200 hover:text-red-600 text-slate-400 flex items-center justify-center transition">

                                                    <i class="fa-solid fa-trash text-xs"></i>

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- PAGINATION --}}
                <div class="px-6 py-5 border-t border-slate-100 bg-slate-50/50">

                    {{ $users->links() }}

                </div>

            </div>

        </div>

        {{-- MODAL CREATE --}}
        <div x-show="openCreate" x-transition
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" x-cloak>

            <div class="bg-white rounded-[32px] w-full max-w-md p-6 sm:p-8 shadow-2xl" @click.away="openCreate = false">

                <div class="flex items-start justify-between mb-6">

                    <div>
                        <h3 class="text-xl font-bold text-slate-800">
                            Tambah User
                        </h3>

                        <p class="text-sm text-slate-400 mt-1">
                            Buat akun pengguna baru.
                        </p>
                    </div>

                    <button @click="openCreate = false"
                        class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition">

                        <i class="fa-solid fa-xmark"></i>

                    </button>

                </div>

                <form action="{{ route('admin.accounts.store') }}" method="POST" class="space-y-4">

                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-2">
                            Nama
                        </label>

                        <input type="text" name="name" required
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-2">
                            Email
                        </label>

                        <input type="email" name="email" required
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-2">
                            Password
                        </label>

                        <input type="password" name="password" required
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-2">
                            Role
                        </label>

                        <select name="role"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-transparent">

                            <option value="guest">
                                Guest
                            </option>

                            <option value="ustadz">
                                Ustadz
                            </option>

                            <option value="admin">
                                Admin
                            </option>

                        </select>
                    </div>

                    <div class="pt-3 flex flex-col sm:flex-row gap-3">

                        <button type="button" @click="openCreate = false"
                            class="w-full py-3 rounded-2xl border border-slate-200 text-slate-600 font-semibold text-sm hover:bg-slate-50 transition">

                            Batal
                        </button>

                        <button type="submit"
                            class="w-full py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm transition">

                            Simpan User
                        </button>

                    </div>

                </form>

            </div>

        </div>

        {{-- MODAL IMPORT --}}
        <div x-show="showImport" x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" x-cloak>

            <div class="relative bg-white w-full max-w-md rounded-[32px] shadow-2xl p-6 sm:p-8"
                @click.away="showImport = false">

                {{-- Close --}}
                <button @click="showImport = false"
                    class="absolute top-5 right-5 w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition">

                    <i class="fa-solid fa-xmark"></i>
                </button>

                {{-- Header --}}
                <div class="mb-6">

                    <h3 class="text-xl font-bold text-slate-800">
                        Import Akun
                    </h3>

                    <p class="text-sm text-slate-400 mt-1 leading-relaxed">
                        Upload file CSV atau Excel untuk menambahkan akun pengguna secara massal.
                    </p>

                </div>

                {{-- Form --}}
                <form action="{{ route('admin.accounts.import') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6" x-data="{ fileName: '' }">

                    @csrf

                    {{-- Upload Area --}}
                    <div class="relative group">
                        <input type="file" name="file_csv" id="file_csv" class="hidden" required
                            @change="fileName = $event.target.files[0].name">

                        <label for="file_csv"
                            class="flex flex-col items-center justify-center border-2 border-dashed border-slate-200 rounded-[32px] p-10 cursor-pointer transition-all duration-300
                      hover:border-emerald-400 hover:bg-emerald-50/30 group-active:scale-[0.98]">

                            {{-- Icon Container --}}
                            <div
                                class="w-20 h-20 rounded-[24px] flex items-center justify-center mb-5 transition-all duration-300
                        bg-slate-50 group-hover:bg-emerald-100 group-hover:rotate-6">
                                <i
                                    class="fa-solid fa-file-csv text-3xl transition-colors duration-300
                          text-slate-300 group-hover:text-emerald-600"></i>
                            </div>

                            {{-- Text Info --}}
                            <template x-if="!fileName">
                                <div class="text-center">
                                    <p class="text-sm font-black text-slate-700 uppercase tracking-wide">Pilih File CSV /
                                        Excel</p>
                                    <p class="text-[10px] text-slate-400 font-bold mt-2 uppercase tracking-[0.1em]">
                                        Header: nama, email, password, role
                                    </p>
                                </div>
                            </template>

                            {{-- File Preview (Muncul setelah pilih file) --}}
                            <template x-if="fileName">
                                <div class="text-center animate-fade-in">
                                    <p class="text-[10px] font-black text-emerald-600 uppercase mb-1">File Terpilih:</p>
                                    <p class="text-sm font-bold text-slate-800 break-all px-4" x-text="fileName"></p>
                                    <button type="button"
                                        @click.prevent="fileName = ''; document.getElementById('file_csv').value = ''"
                                        class="mt-3 text-[10px] font-black text-red-400 hover:text-red-600 uppercase tracking-widest">
                                        Ganti File
                                    </button>
                                </div>
                            </template>
                        </label>
                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-col gap-4">
                        <button type="submit"
                            class="w-full py-4 rounded-2xl bg-emerald-600 text-white text-xs font-black uppercase tracking-[0.2em] shadow-lg shadow-emerald-100 transition-all
                       hover:bg-emerald-700 hover:shadow-emerald-200 active:scale-95 disabled:opacity-50"
                            :disabled="!fileName">
                            Mulai Proses Import
                        </button>

                        <a href="{{ asset('templates/template_user.csv') }}"
                            class="group flex items-center justify-center gap-2 py-2 text-[10px] font-black text-slate-400 hover:text-emerald-600 transition-colors uppercase tracking-widest">
                            <i class="fa-solid fa-download text-[8px] group-hover:animate-bounce"></i>
                            Unduh Template CSV
                        </a>
                    </div>
                </form>

            </div>

        </div>

    </div>

    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
@endsection
