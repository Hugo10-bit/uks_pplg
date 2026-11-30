<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password — SigapUKS</title>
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
    <style>
        .auth-bg {
            background-color: #f1f5f9;
            background-image:
                linear-gradient(180deg, rgba(15, 23, 42, 0.35) 0%, rgba(15, 23, 42, 0.55) 100%),
                url('{{ asset('images/bg-login.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>
</head>
<body class="auth-bg min-h-screen flex flex-col justify-center items-center p-4 font-sans antialiased text-slate-900">

    <main class="w-full sm:max-w-md">
        <div class="bg-white/95 backdrop-blur-sm shadow-xl border border-slate-200/90 rounded-xl px-6 py-8 sm:px-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Atur Ulang Password</h1>
                <p class="text-xs text-slate-500 mt-1">Masukkan nama akun Anda dan buat kata sandi baru (min. 8 karakter).</p>
            </div>

            <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Pengguna atau Email</label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           autofocus
                           class="w-full px-3.5 py-2.5 rounded-lg bg-white border {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-500/20 transition"
                           placeholder="Masukkan nama akun terdaftar">
                    @error('name')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password Baru</label>
                    <input type="password"
                           id="password"
                           name="password"
                           minlength="8"
                           required
                           class="w-full px-3.5 py-2.5 rounded-lg bg-white border {{ $errors->has('password') ? 'border-rose-400' : 'border-slate-300' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-500/20 transition"
                           placeholder="Minimal 8 karakter">
                    @error('password')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           minlength="8"
                           required
                           class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-500/20 transition"
                           placeholder="Ulangi password baru">
                </div>

                <div class="flex items-center justify-between pt-2">
                    <a href="{{ route('login') }}" class="text-xs font-medium text-slate-600 hover:text-slate-900 underline">
                        Kembali ke Login
                    </a>

                    <button type="submit"
                            class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 active:bg-slate-950 text-white font-semibold rounded-lg text-xs uppercase tracking-wider transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                        Simpan Password
                    </button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
