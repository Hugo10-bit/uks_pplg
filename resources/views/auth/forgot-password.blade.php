<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password — Sistem Informasi UKS</title>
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
    <style>
        ::selection { background-color: #fecdd3; color: #881337; }
        input { caret-color: #e11d48; }
    </style>
</head>
<body class="bg-slate-950 min-h-screen flex items-center justify-center p-4 font-sans antialiased text-slate-900">

    <main class="w-full max-w-[400px]">
        <div class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-2xl shadow-black/40">
            <!-- Header -->
            <div class="px-8 pt-8 pb-6 border-b border-slate-100 text-center">
                <div class="w-12 h-12 mx-auto rounded-xl bg-rose-600 text-white flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-key"></i>
                </div>
                <h1 class="text-xl font-bold tracking-tight text-slate-900">Atur Ulang Password</h1>
                <p class="text-xs text-slate-500 mt-1">Masukkan nama akun Anda dan buat kata sandi baru (min. 8 karakter)</p>
            </div>

            <div class="p-8">
                <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Pengguna atau Email</label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               autofocus
                               class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-500 bg-rose-50/30' : 'border-slate-300' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-600 transition duration-150"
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
                               class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('password') ? 'border-rose-500 bg-rose-50/30' : 'border-slate-300' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-600 transition duration-150"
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
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-600 transition duration-150"
                               placeholder="Ulangi password baru">
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 px-4 bg-rose-600 hover:bg-rose-700 active:bg-rose-800 text-white font-semibold rounded-xl text-sm transition duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 focus-visible:ring-offset-2">
                        Simpan Password Baru
                    </button>

                    <div class="text-center pt-1">
                        <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                            &larr; Kembali ke Login
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>

</body>
</html>
