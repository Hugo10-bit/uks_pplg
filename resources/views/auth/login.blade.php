<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Informasi UKS</title>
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
        ::selection { background-color: #fecdd3; color: #881337; }
        input { caret-color: #e11d48; }
    </style>
</head>
<body class="bg-slate-950 min-h-screen flex items-center justify-center p-4 font-sans antialiased text-slate-900">

    <!-- Floating Toast Notification (Logout / Reset Password / Login Error) -->
    @if(session('success') || session('error'))
    <div class="fixed top-5 right-5 z-50 max-w-sm w-full"
         x-data="{ show: true }"
         x-init="setTimeout(() => show = false, 5000)"
         x-show="show"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        @if(session('success'))
        <div role="alert" class="flex items-start gap-3 p-4 rounded-xl bg-white border border-emerald-200 shadow-lg text-slate-800">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="flex-1 text-xs leading-relaxed">
                <p class="font-bold text-slate-900">Berhasil</p>
                <p class="text-slate-600 mt-0.5">{{ session('success') }}</p>
            </div>
            <button type="button" @click="show = false" class="text-slate-400 hover:text-slate-600 p-1">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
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
            <button type="button" @click="show = false" class="text-slate-400 hover:text-slate-600 p-1">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>
        @endif
    </div>
    @endif

    <main class="w-full max-w-[400px]">
        <div class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-2xl shadow-black/40">
            <!-- Header -->
            <div class="px-8 pt-8 pb-6 border-b border-slate-100 text-center">
                <div class="w-12 h-12 mx-auto rounded-xl bg-rose-600 text-white flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-notes-medical"></i>
                </div>
                <h1 class="text-xl font-bold tracking-tight text-slate-900">Sistem Informasi UKS</h1>
                <p class="text-xs text-slate-500 mt-1">SMK Telkom Banjarbaru</p>
            </div>

            <!-- Form Login: Hanya Nama, Password, Forgot Password, Button Login -->
            <div class="p-8" x-data="{ showPassword: false }">
                <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Nama -->
                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                                <i class="fa-regular fa-user text-sm"></i>
                            </span>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required
                                   autofocus
                                   autocomplete="username"
                                   class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-500 bg-rose-50/30' : 'border-slate-300' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-600 transition duration-150"
                                   placeholder="Masukkan nama pengguna">
                        </div>
                        @error('name')
                            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password (min 8 karakter) -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-semibold text-slate-700">Password</label>
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-rose-600 hover:text-rose-700 focus-visible:outline-none focus-visible:underline">
                                Forgot Password?
                            </a>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                                <i class="fa-solid fa-lock text-sm"></i>
                            </span>
                            <input :type="showPassword ? 'text' : 'password'"
                                   id="password"
                                   name="password"
                                   minlength="8"
                                   required
                                   autocomplete="current-password"
                                   class="w-full pl-10 pr-10 py-2.5 rounded-xl border {{ $errors->has('password') ? 'border-rose-500 bg-rose-50/30' : 'border-slate-300' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-600 transition duration-150"
                                   placeholder="Minimal 8 karakter">
                            <button type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none"
                                    aria-label="Tampilkan atau sembunyikan password">
                                <i class="fa-regular text-sm" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Button Login -->
                    <button type="submit"
                            class="w-full py-2.5 px-4 bg-rose-600 hover:bg-rose-700 active:bg-rose-800 text-white font-semibold rounded-xl text-sm transition duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 focus-visible:ring-offset-2">
                        Login
                    </button>
                </form>
            </div>
        </div>
    </main>

</body>
</html>
