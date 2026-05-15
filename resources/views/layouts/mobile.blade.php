<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Santri')</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen flex justify-center">

    <!-- APP CONTAINER -->
    <div class="w-full max-w-md min-h-screen relative bg-slate-50 overflow-hidden">

        <!-- CONTENT -->
        <main class="pb-28">
            @yield('content')
        </main>

        <!-- BOTTOM NAV -->
        <nav
            class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-md z-40
                   bg-white border-t border-slate-100 px-6 py-2
                   flex justify-between items-center">

            <!-- HOME -->
            <a href="{{ route('user.dashboard') }}"
                class="flex flex-col items-center text-xs {{ request()->routeIs('user.dashboard') ? 'text-emerald-600' : 'text-slate-400' }}">
                <i class="fa-solid fa-house text-lg"></i>
                <span>Home</span>
            </a>

            <!-- HAFALAN -->
            <a href="{{ route('user.tahfidz.index') }}"
                class="flex flex-col items-center text-xs {{ request()->routeIs('hafalan.*') ? 'text-emerald-600' : 'text-slate-400' }}">
                <i class="fa-solid fa-book-quran text-lg"></i>
                <span>Hafalan</span>
            </a>

            <!-- CENTER BUTTON -->
            <div class="relative -mt-6">
                <button
                    class="w-14 h-14 bg-emerald-600 text-white rounded-2xl flex items-center justify-center shadow-md active:scale-95 transition">
                    <i class="fa-solid fa-qrcode"></i>
                </button>
            </div>

            <!-- SPP -->
            <a href="#"
                class="flex flex-col items-center text-xs {{ request()->routeIs('spp.*') ? 'text-emerald-600' : 'text-slate-400' }}">
                <i class="fa-solid fa-wallet text-lg"></i>
                <span>SPP</span>
            </a>

            <!-- PROFILE -->
            <a href="{{ route('user.profile') }}"
                class="flex flex-col items-center text-xs {{ request()->routeIs('user.profile') ? 'text-emerald-600' : 'text-slate-400' }}">
                <i class="fa-solid fa-user text-lg"></i>
                <span>Profil</span>
            </a>

        </nav>

    </div>

    @stack('scripts')

</body>
</html>
