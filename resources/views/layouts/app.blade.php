<!DOCTYPE html>
<html lang="id" class="h-full"> {{-- Tambahkan h-full di sini --}}

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Resmi Pondok Pesantren')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="`">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background-color: #fcfcfc;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

{{-- Gunakan flex flex-col dan min-h-screen pada body --}}

<body class="text-slate-800 bg-[#F8FAFC] antialiased flex flex-col min-h-screen">

    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-4">
                {{-- Gunakan placeholder jika logo.png belum ada agar tidak broken image --}}
                <img src="{{ asset('Logo.png') }}" alt="Logo Pondok" class="w-12 h-12 rounded object-contain">
                <div>
                    <h1 class="text-xl font-bold text-emerald-900 leading-tight uppercase tracking-tight">
                        Pondok Pesantren Daarul Hikmah
                    </h1>
                    <p class="text-xs text-slate-500 font-medium">Cinangka Wates, RT.02/RW.04 Kec. Ciampea, Kab. Bogor
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-4 border-l pl-4 border-slate-100">
                @auth
                    <div class="text-right hidden md:block">
                        <p class="text-[10px] text-emerald-900 uppercase tracking-widest font-bold">
                            {{ Auth::user()->role ?? 'ADMIN' }}
                        </p>
                        <p class="text-sm font-bold uppercase text-slate-400 leading-none">
                            {{ Auth::user()->name ?? 'USER' }}
                        </p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" id="logout-form">
                        @csrf
                        <button type="submit" onclick="return confirmLogout(event)"
                            class="flex items-center gap-2 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white px-4 py-2 rounded-full transition-all duration-300 group shadow-sm border border-red-100">
                            <span class="text-xs font-bold hidden md:inline">Logout</span>
                            <i class="fa-solid fa-power-off group-hover:rotate-90 transition-transform duration-300"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-emerald-700 hover:text-emerald-900">
                        Login Ke Portal <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <nav class="bg-emerald-900 text-white sticky top-0 z-50 shadow-md">
        <div class="max-w-6xl mx-auto px-4">
            <ul
                class="flex overflow-x-auto whitespace-nowrap gap-8 py-3 text-sm font-medium uppercase tracking-wider items-center no-scrollbar">
                <li>
                    <a href="{{ route('admin.dashboard') }}"
                        class="hover:text-yellow-400 transition {{ request()->routeIs('admin.dashboard') ? 'text-yellow-400' : '' }}">Beranda</a>
                </li>

                <li>
                    <a href="{{ route('admin.dataSantri') }}"
                        class="hover:text-yellow-400 transition {{ request()->routeIs('admin.dataSantri') ? 'text-yellow-400' : '' }}">Manajemen
                        Santri</a>
                </li>

                <li>
                    <a href="{{ route('admin.tahfidz.riwayat') }}"
                        class="hover:text-yellow-400 transition {{ request()->routeIs('admin.tahfidz.riwayat') ? 'text-yellow-400' : '' }}">Riwayat
                        Hafalan</a>
                </li>

                @role('admin')
                    <li>
                        <a href="{{ route('admin.accounts.index') }}"
                            class="hover:text-yellow-400 transition {{ request()->routeIs('admin.accounts.*') ? 'text-yellow-400' : '' }}">
                            Manajemen Akun
                        </a>
                    </li>
                @endrole


                {{-- <li>
                    <a href="#" class="hover:text-yellow-400 transition">Kedisiplinan</a>
                </li> --}}

                <li>
                    <a href="{{ route('admin.SmartInsight.index') }}"
                        class="text-yellow-400 font-bold hover:text-white transition">
                        <i class="fa-solid fa-chart-line mr-1"></i> Smart Insight
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    {{-- flex-grow di sini akan memaksa konten mengambil sisa ruang kosong --}}
    <main class="max-w-6xl mx-auto px-4 py-8 w-full flex-grow">
        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-400 py-10 px-4 w-full">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-8 border-b border-slate-800 pb-8 text-sm">
            <div>
                <h4 class="text-white font-bold mb-4">Pondok Pesantren Daarul Hikmah</h4>
                <p class="max-w-xs leading-relaxed">Mencetak santri mandiri yang unggul dalam Imtaq dan Iptek.</p>
            </div>
            <div class="md:text-right">
                <p class="text-white font-bold mb-4">Hubungi Kesantrian</p>
                <p class="text-xs">Email: dhdaarulhikmah24@gmail.com</p>
                <p class="text-xs">WhatsApp: 0813-8790-5464</p>
            </div>
        </div>
        <div class="max-w-6xl mx-auto pt-8 text-center text-[10px] uppercase tracking-[0.2em]">
            &copy; 2026 Pengelola Sistem Informasi Pondok.
        </div>
    </footer>

    <script>
        function confirmLogout(event) {
            event.preventDefault();
            if (confirm("Apakah Anda yakin ingin keluar dari sistem?")) {
                document.getElementById('logout-form').submit();
            }
        }
    </script>

    <!-- TOAST -->
    @if (session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed top-5 left-1/2 -translate-x-1/2 z-50">
            <div class="bg-emerald-600 text-white px-5 py-3 rounded-xl shadow-2xl text-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed top-5 left-1/2 -translate-x-1/2 z-50 w-full max-w-sm px-4">
            <div class="bg-red-600 text-white px-5 py-3 rounded-xl shadow-2xl text-sm flex items-center gap-3">
                <i class="fa-solid fa-circle-exclamation shrink-0"></i>
                <ul class="list-none p-0 m-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @stack('scripts')
</body>

</html>
