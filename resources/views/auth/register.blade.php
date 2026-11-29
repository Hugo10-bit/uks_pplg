<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up — Sistem Informasi UKS</title>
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
            animation: cardFadeIn 0.3s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        @keyframes cardFadeIn {
            from { opacity: 0; transform: translateY(10px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
    </style>
</head>
<body class="login-bg min-h-screen flex items-center justify-center p-4 font-sans antialiased text-white">

    <main class="w-full max-w-[410px]">
        <div class="glass-card rounded-2xl px-8 py-9">
            <!-- Header -->
            <div class="text-center mb-6">
                <div class="w-16 h-16 mx-auto mb-3.5 rounded-2xl bg-white overflow-hidden shadow-lg shadow-black/25 flex items-center justify-center">
                    <img src="{{ asset('images/logo-uks.jpg') }}" alt="Logo SI UKS" class="w-full h-full object-cover scale-125">
                </div>
                <h1 class="text-3xl font-bold tracking-tight text-white">Sign Up</h1>
                <p class="text-xs text-white/65 mt-1.5">Daftar Akun Petugas &bull; Sistem Informasi UKS</p>
            </div>

            <!-- Form Sign Up -->
            <div x-data="{ showPassword: false, showConfirm: false }">
                <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Nama -->
                    <div>
                        <label for="name" class="sr-only">Nama Lengkap</label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               autofocus
                               autocomplete="name"
                               class="w-full px-5 py-3 rounded-full bg-white/10 border {{ $errors->has('name') ? 'border-rose-400 bg-rose-500/15' : 'border-white/25' }} text-sm text-white placeholder:text-white/65 focus:outline-none focus:border-white/75 focus:bg-white/15 transition duration-200"
                               placeholder="Nama lengkap">
                        @error('name')
                            <p class="text-xs text-rose-300 mt-1.5 pl-4">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="sr-only">Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autocomplete="email"
                               class="w-full px-5 py-3 rounded-full bg-white/10 border {{ $errors->has('email') ? 'border-rose-400 bg-rose-500/15' : 'border-white/25' }} text-sm text-white placeholder:text-white/65 focus:outline-none focus:border-white/75 focus:bg-white/15 transition duration-200"
                               placeholder="Alamat email">
                        @error('email')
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
                                   autocomplete="new-password"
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

                    <!-- Konfirmasi Password -->
                    <div>
                        <label for="password_confirmation" class="sr-only">Konfirmasi Password</label>
                        <div class="relative">
                            <input :type="showConfirm ? 'text' : 'password'"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   minlength="8"
                                   required
                                   autocomplete="new-password"
                                   class="w-full pl-5 pr-11 py-3 rounded-full bg-white/10 border border-white/25 text-sm text-white placeholder:text-white/65 focus:outline-none focus:border-white/75 focus:bg-white/15 transition duration-200"
                                   placeholder="Konfirmasi password">
                            <button type="button"
                                    @click="showConfirm = !showConfirm"
                                    class="absolute inset-y-0 right-0 flex items-center pr-4 text-white/60 hover:text-white focus:outline-none transition"
                                    aria-label="Tampilkan atau sembunyikan konfirmasi password">
                                <i class="fa-regular text-sm" :class="showConfirm ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Button Sign Up -->
                    <div class="pt-2">
                        <button type="submit"
                                class="w-full py-3 px-5 bg-white hover:bg-slate-100 active:scale-[0.99] text-slate-900 font-bold rounded-full text-sm shadow-lg shadow-black/20 transition duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-900">
                            Sign Up
                        </button>
                    </div>

                    <!-- Link ke Login -->
                    <p class="text-center text-xs text-white/75 pt-2">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-bold text-white hover:underline ml-1">
                            Login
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
