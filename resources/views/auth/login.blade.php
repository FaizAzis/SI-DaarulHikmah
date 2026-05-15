<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Daarul Hikmah SIAKAD</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body, html { height: 100%; margin: 0; font-family: 'Inter', sans-serif; overflow: hidden; }
        .login-bg {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(rgba(6, 78, 59, 0.95), rgba(6, 78, 59, 0.95)),
                        url('https://images.unsplash.com/photo-1590076247563-7ee63326d07c?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="text-white antialiased">

    <div class="login-bg px-6">
        <div class="w-full max-w-md">

            <div class="text-center mb-10">
                <a href="/" class="inline-flex items-center gap-2 mb-6 text-emerald-200/60 hover:text-amber-400 transition text-sm font-medium">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
                </a>
                <div class="w-16 h-16 bg-amber-400 rounded-2xl flex items-center justify-center text-emerald-900 mx-auto mb-4 shadow-2xl shadow-amber-400/20">
                    <i class="fa-solid fa-user-lock text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold tracking-tight">Masuk ke Sistem</h2>
                <p class="text-emerald-200/50 text-xs mt-2 uppercase tracking-[0.2em]">Pondok Pesantren Daarul Hikmah</p>
            </div>

            <div class="glass-card p-8 rounded-3xl shadow-2xl">
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-emerald-200/70 mb-2 ml-1">Email atau NIS</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-emerald-200/40">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <input type="email" name="email" required
                                class="w-full bg-white/5 border border-white/10 rounded-xl py-3 pl-11 pr-4 focus:outline-none focus:ring-2 focus:ring-amber-400/50 focus:border-amber-400 transition text-sm placeholder:text-white/20"
                                placeholder="nama@email.com">
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between mb-2">
                            <label class="block text-xs font-bold uppercase tracking-widest text-emerald-200/70 ml-1">Kata Sandi</label>
                            <a href="#" class="text-[10px] text-amber-400 hover:underline">Lupa?</a>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-emerald-200/40">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" name="password" required
                                class="w-full bg-white/5 border border-white/10 rounded-xl py-3 pl-11 pr-4 focus:outline-none focus:ring-2 focus:ring-amber-400/50 focus:border-amber-400 transition text-sm placeholder:text-white/20"
                                placeholder="••••••••">
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="remember" class="w-4 h-4 rounded border-white/10 bg-white/5 text-amber-400 focus:ring-amber-400/50 transition cursor-pointer">
                        <label for="remember" class="ml-2 text-xs text-emerald-200/60 cursor-pointer select-none">Ingat saya di perangkat ini</label>
                    </div>

                    <button type="submit" class="w-full bg-amber-400 hover:bg-amber-300 text-emerald-950 font-bold py-3.5 rounded-xl transition shadow-lg shadow-amber-400/10">
                        Masuk Sekarang
                    </button>
                </form>
            </div>

            <p class="text-center mt-8 text-[11px] text-emerald-200/40 leading-relaxed uppercase tracking-wider">
                Kesulitan masuk? <br> Hubungi Bagian IT atau Kesantrian Daarul Hikmah.
            </p>
        </div>
    </div>

</body>
</html>
