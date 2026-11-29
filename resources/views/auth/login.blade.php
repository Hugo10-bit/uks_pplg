<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Informasi UKS</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-uks.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @view-transition { navigation: auto; }
        html { scroll-behavior: smooth; }
        [x-cloak] { display: none !important; }
        ::selection { background-color: rgba(255, 255, 255, 0.25); color: #ffffff; }
        input { caret-color: #ffffff; }
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-text-fill-color: #ffffff;
            -webkit-box-shadow: 0 0 0px 1000px rgba(15, 23, 42, 0.55) inset;
            transition: background-color 5000s ease-in-out 0s;
        }
        .login-bg {
            background-color: #0d1b1e;
            background-image:
                linear-gradient(180deg, rgba(10, 22, 26, 0.45) 0%, rgba(10, 22, 26, 0.65) 100%),
                url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .glass-card {
            background: rgba(15, 28, 34, 0.42);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.55);
        }
        @keyframes toastShrink {
            from { width: 100%; }
            to { width: 0%; }
        }
        .toast-progress {
            animation: toastShrink 6.5s linear forwards;
        }
    </style>
</head>
<body class="login-bg min-h-screen flex items-center justify-center p-4 font-sans antialiased text-white">

    <!-- Floating Toast Notification (Logout / Reset Password / Login Error) -->
    @if(session('success') || session('error'))
    <div class="fixed top-5 right-5 z-50 max-w-sm w-full"
         x-data="{ show: true }"
         x-init="setTimeout(() => show = false, 6500)"
         x-show="show"
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        @if(session('success'))
        <div role="alert" class="rounded-2xl bg-slate-900/90 backdrop-blur-md border border-emerald-400/35 shadow-2xl text-white overflow-hidden">
            <div class="flex items-start gap-3 p-4">
                <div class="w-9 h-9 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-circle-check text-base"></i>
                </div>
                <div class="flex-1 text-xs leading-relaxed">
                    <p class="font-bold text-white">Berhasil!</p>
                    <p class="text-slate-200 mt-0.5">{{ session('success') }}</p>
                </div>
                <button type="button" @click="show = false" class="text-slate-400 hover:text-white p-1" aria-label="Tutup notifikasi">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>
            <div class="h-1 bg-emerald-500/20 w-full">
                <div class="h-full bg-emerald-400 toast-progress"></div>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div role="alert" class="flex items-start gap-3 p-4 rounded-2xl bg-slate-900/85 backdrop-blur-md border border-rose-400/30 shadow-xl text-white">
            <div class="w-8 h-8 rounded-lg bg-rose-500/20 text-rose-300 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <div class="flex-1 text-xs leading-relaxed">
                <p class="font-bold text-white">Perhatian</p>
                <p class="text-slate-200 mt-0.5">{{ session('error') }}</p>
            </div>
            <button type="button" @click="show = false" class="text-slate-400 hover:text-white p-1" aria-label="Tutup notifikasi">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>
        @endif
    </div>
    @endif

    <main class="w-full max-w-[390px]">
        <div class="glass-card rounded-2xl px-8 py-10">
            <!-- Header -->
            <div class="text-center mb-7">
                <div class="w-16 h-16 mx-auto mb-3.5 rounded-2xl bg-white overflow-hidden shadow-lg shadow-black/25 flex items-center justify-center">
                    <img src="{{ asset('images/logo-uks.jpg') }}" alt="Logo SI UKS" class="w-full h-full object-cover scale-125">
                </div>
                <h1 class="text-3xl font-bold tracking-tight text-white">Login</h1>
                <p class="text-xs text-white/65 mt-1.5">Sistem Informasi UKS &bull; SMK Telkom Banjarbaru</p>
            </div>

            <!-- Form Login: Hanya Nama, Password, Forgot Password, Button Login -->
            <div x-data="{ showPassword: false }">
                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Nama -->
                    <div>
                        <label for="name" class="sr-only">Nama</label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               autofocus
                               autocomplete="username"
                               class="w-full px-5 py-3 rounded-full bg-white/10 border {{ $errors->has('name') ? 'border-rose-400 bg-rose-500/15' : 'border-white/25' }} text-sm text-white placeholder:text-white/65 focus:outline-none focus:border-white/75 focus:bg-white/15 transition duration-200"
                               placeholder="Nama pengguna">
                        @error('name')
                            <p class="text-xs text-rose-300 mt-1.5 pl-4">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password (min 8 karakter) -->
                    <div>
                        <label for="password" class="sr-only">Password</label>
                        <div class="relative">
                            <input :type="showPassword ? 'text' : 'password'"
                                   id="password"
                                   name="password"
                                   minlength="8"
                                   required
                                   autocomplete="current-password"
                                   class="w-full pl-5 pr-11 py-3 rounded-full bg-white/10 border {{ $errors->has('password') ? 'border-rose-400 bg-rose-500/15' : 'border-white/25' }} text-sm text-white placeholder:text-white/65 focus:outline-none focus:border-white/75 focus:bg-white/15 transition duration-200"
                                   placeholder="Password (min. 8 karakter)">
                            <button type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 flex items-center pr-4 text-white/60 hover:text-white focus:outline-none transition"
                                    aria-label="Tampilkan atau sembunyikan password">
                                <i class="fa-regular text-sm" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-xs text-rose-300 mt-1.5 pl-4">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Forgot Password -->
                    <div class="flex justify-end px-1 pt-0.5">
                        <a href="{{ route('password.request') }}"
                           class="text-xs font-medium text-white/80 hover:text-white hover:underline transition">
                            Forgot Password?
                        </a>
                    </div>

                    <!-- Button Login -->
                    <div class="pt-1">
                        <button type="submit"
                                class="w-full py-3 px-5 bg-white hover:bg-slate-100 active:scale-[0.99] text-slate-900 font-bold rounded-full text-sm shadow-lg shadow-black/20 transition duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-900">
                            Login
                        </button>
                    </div>

                    <!-- Link ke Sign Up -->
                    <p class="text-center text-xs text-white/75 pt-2">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-bold text-white hover:underline ml-1">
                            Sign Up
                        </a>
                    </p>
                </form>
            </div>
        </div>
    </main>

    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>
