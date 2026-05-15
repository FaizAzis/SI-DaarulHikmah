<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daarul Hikmah | Portal Resmi</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        body,
        html {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        .hero-bg {
            min-height: 100vh;
            background:
                linear-gradient(rgba(6, 78, 59, 0.92), rgba(6, 78, 59, 0.92)),
                url('https://images.unsplash.com/photo-1590076247563-7ee63326d07c?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>

<body class="text-white antialiased">

    <div class="hero-bg flex flex-col">

        <!-- NAVBAR -->
        <nav class="px-4 sm:px-6 lg:px-12 py-5">
            <div class="max-w-7xl mx-auto flex items-center justify-between">

                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center">
                        <img src="logoPutih.png" alt="Logo">
                    </div>

                    <span class="text-sm sm:text-lg font-bold tracking-widest uppercase">
                        Daarul Hikmah
                    </span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-4">

                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold border-b-2 border-amber-400 pb-1">
                            Dashboard
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="px-5 py-2 rounded-full bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition text-sm font-bold">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-6 py-2 rounded-full bg-white/10 border border-white/20 text-sm font-bold hover:bg-amber-400 hover:text-emerald-900 transition">
                            Masuk
                        </a>
                    @endauth

                </div>

            </div>
        </nav>


        <!-- HERO -->
        <main class="flex-1 flex items-center justify-center px-4 sm:px-6">
            <div class="max-w-4xl text-center">

                <span
                    class="text-amber-400 text-[10px] sm:text-xs md:text-sm font-bold uppercase tracking-[0.3em] block mb-4">
                    Pondok Pesantren Modern
                </span>

                <h1 class="text-3xl sm:text-5xl md:text-6xl lg:text-7xl font-bold leading-tight mb-5">
                    Mendidik
                    <span class="italic font-light">dengan</span>
                    Hati.
                </h1>

                <p class="text-sm sm:text-base md:text-lg text-emerald-100/80 max-w-2xl mx-auto leading-relaxed mb-8">
                    Selamat datang di portal monitoring santri. Pantau hafalan,
                    akademik, dan administrasi dalam satu sistem terintegrasi.
                </p>

                <!-- Tombol Mobile -->
                <div class="md:hidden flex justify-center">
                    @guest
                        <a href="{{ route('login') }}"
                            class="px-8 py-3 bg-amber-400 text-emerald-900 rounded-full font-bold text-sm hover:bg-amber-300 transition">
                            Masuk
                        </a>
                    @endguest
                </div>

            </div>
        </main>

        <!-- Footer -->
        <footer class="px-4 sm:px-6 lg:px-12 py-6 border-t border-white/10 text-center sm:text-left">
            <div
                class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-center md:justify-between gap-4 text-[10px] sm:text-xs uppercase tracking-[0.2em] text-emerald-100/60">

                <p>
                    © 2026 Pengelola Sistem Informasi Daarul Hikmah
                </p>

                <div class="flex justify-center md:justify-end gap-4 sm:gap-6">
                    <a href="#" class="hover:text-amber-400 transition">Instagram</a>
                    <a href="#" class="hover:text-amber-400 transition">WhatsApp</a>
                    <a href="#" class="hover:text-amber-400 transition">Lokasi</a>
                </div>

            </div>
        </footer>

    </div>

</body>

</html>
