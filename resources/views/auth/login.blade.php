<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SigapUKS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sigapuks.png') }}">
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
        [x-cloak] { display: none !important; }
        .auth-bg {
            background-color: #f1f5f9;
            background-image:
                linear-gradient(180deg, rgba(15, 23, 42, 0.35) 0%, rgba(15, 23, 42, 0.55) 100%),
                url('{{ asset('images/bg-login.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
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
<body class="auth-bg min-h-screen flex flex-col justify-center items-center p-4 font-sans antialiased text-slate-900">

    @if(session('success') || session('error'))
    <div class="fixed top-5 right-5 z-50 max-w-sm w-full"
         x-data="{ show: true }"
         x-init="setTimeout(() => show = false, 6500)"
         x-show="show"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        @if(session('success'))
        <div role="alert" class="rounded-xl bg-white border border-emerald-200 shadow-lg text-slate-800 overflow-hidden">
            <div class="flex items-start gap-3 p-4">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="flex-1 text-xs leading-relaxed">
                    <p class="font-bold text-slate-900">Berhasil</p>
                    <p class="text-slate-600 mt-0.5">{{ session('success') }}</p>
                </div>
                <button type="button" @click="show = false" class="text-slate-400 hover:text-slate-600 p-1" aria-label="Tutup">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>
            <div class="h-1 bg-emerald-100 w-full">
                <div class="h-full bg-emerald-500 toast-progress"></div>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div role="alert" class="flex items-start gap-3 p-4 rounded-xl bg-white border border-rose-200 shadow-lg text-slate-800">
            <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <div class="flex-1 text-xs leading-relaxed">
                <p class="font-bold text-slate-900">Perhatian</p>
                <p class="text-slate-600 mt-0.5">{{ session('error') }}</p>
            </div>
            <button type="button" @click="show = false" class="text-slate-400 hover:text-slate-600 p-1" aria-label="Tutup">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>
        @endif
    </div>
    @endif

    <main class="w-full sm:max-w-md">
        <div class="bg-white/95 backdrop-blur-sm shadow-xl border border-slate-200/90 rounded-xl px-6 py-8 sm:px-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Halaman Login</h1>
                <p class="text-xs text-slate-500 mt-1"><span class="font-semibold text-[#005A8D]">Sigap</span><span class="font-semibold text-[#48A800]">UKS</span> &bull; Sistem Informasi UKS</p>
            </div>

            <div x-data="{ showPassword: false }">
                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Pengguna atau Email</label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               autofocus
                               autocomplete="username"
                               class="w-full px-3.5 py-2.5 rounded-lg bg-white border {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-500/20 transition"
                               placeholder="Masukkan nama pengguna">
                        @error('name')
                            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                        <div class="relative">
                            <input :type="showPassword ? 'text' : 'password'"
                                   id="password"
                                   name="password"
                                   minlength="8"
                                   required
                                   autocomplete="current-password"
                                   class="w-full pl-3.5 pr-10 py-2.5 rounded-lg bg-white border {{ $errors->has('password') ? 'border-rose-400' : 'border-slate-300' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-500/20 transition"
                                   placeholder="Minimal 8 karakter">
                            <button type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-700 focus:outline-none"
                                    aria-label="Tampilkan atau sembunyikan password">
                                <i class="fa-regular text-sm" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <a href="{{ route('password.request') }}"
                           class="text-xs font-medium text-slate-600 hover:text-slate-900 underline">
                            Forgot Password?
                        </a>

                        <button type="submit"
                                class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 active:bg-slate-950 text-white font-semibold rounded-lg text-xs uppercase tracking-wider transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                            Log in
                        </button>
                    </div>

                    <div class="pt-4 mt-4 border-t border-slate-200 text-center">
                        <p class="text-xs text-slate-600">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="font-semibold text-[#2563EB] hover:underline ml-1">
                                Sign Up
                            </a>
                        </p>
                    </div>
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
