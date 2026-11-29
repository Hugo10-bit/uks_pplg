<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Informasi UKS SMK Telkom Banjarbaru</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-rose-950 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md" x-data="{
        fillAdmin() {
            document.getElementById('email').value = 'admin@uks.sch.id';
            document.getElementById('password').value = 'password';
        },
        fillPetugas() {
            document.getElementById('email').value = 'petugas@uks.sch.id';
            document.getElementById('password').value = 'password';
        }
    }">
        <!-- Card Container -->
        <div class="bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl overflow-hidden border border-white/20">
            <!-- Header Brand -->
            <div class="bg-gradient-to-r from-rose-600 to-red-600 p-8 text-center text-white relative overflow-hidden">
                <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-white/10 rounded-full blur-xl pointer-events-none"></div>
                <div class="w-16 h-16 mx-auto rounded-2xl bg-white text-rose-600 flex items-center justify-center shadow-lg text-2xl font-bold mb-3">
                    <i class="fa-solid fa-notes-medical"></i>
                </div>
                <h1 class="text-2xl font-extrabold tracking-tight">SISTEM INFORMASI UKS</h1>
                <p class="text-rose-100 text-xs mt-1 font-medium">Unit Kesehatan Sekolah • SMK Telkom Banjarbaru</p>
                <div class="mt-2 inline-block px-3 py-0.5 bg-rose-700/50 rounded-full text-[11px] font-semibold tracking-wider uppercase border border-rose-400/30">
                    Pra PKL PPLG 2026/2027
                </div>
            </div>

            <!-- Login Form -->
            <div class="p-8">
                @if(session('success'))
                <div class="mb-5 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-5 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Alamat Email Petugas</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <i class="fa-solid fa-envelope text-sm"></i>
                            </span>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                                   class="w-full pl-9 pr-3 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-rose-500 bg-rose-50/30' : 'border-slate-300' }} text-sm focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition placeholder:text-slate-400"
                                   placeholder="nama@uks.sch.id">
                        </div>
                        @error('email')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <i class="fa-solid fa-lock text-sm"></i>
                            </span>
                            <input type="password" id="password" name="password" required
                                   class="w-full pl-9 pr-3 py-2.5 rounded-xl border {{ $errors->has('password') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition placeholder:text-slate-400"
                                   placeholder="••••••••">
                        </div>
                        @error('password')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                            <span>Ingat saya</span>
                        </label>
                        <span class="text-slate-400">Laravel 12 & MySQL</span>
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 bg-gradient-to-r from-rose-600 to-red-600 hover:from-rose-700 hover:to-red-700 text-white font-semibold rounded-xl text-sm shadow-md shadow-rose-600/30 transition transform active:scale-[0.98] flex items-center justify-center gap-2">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span>Masuk ke Dashboard</span>
                    </button>
                </form>

                <!-- Quick Test Credentials Box -->
                <div class="mt-6 pt-5 border-t border-slate-200">
                    <p class="text-[11px] font-semibold text-slate-500 text-center uppercase tracking-wider mb-2">Akun Uji Coba Cepat (Penguji / Guru)</p>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" @click="fillAdmin()" class="py-2 px-3 rounded-lg border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-medium flex items-center justify-center gap-1.5 transition">
                            <i class="fa-solid fa-user-shield text-amber-600"></i>
                            <span>Admin UKS</span>
                        </button>
                        <button type="button" @click="fillPetugas()" class="py-2 px-3 rounded-lg border border-emerald-300 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-medium flex items-center justify-center gap-1.5 transition">
                            <i class="fa-solid fa-user-nurse text-emerald-600"></i>
                            <span>Petugas UKS</span>
                        </button>
                    </div>
                    <p class="text-[10px] text-slate-400 text-center mt-2">Password default: <code class="bg-slate-100 px-1 py-0.5 rounded text-slate-600 font-mono">password</code></p>
                </div>
            </div>
        </div>

        <p class="text-center text-slate-400 text-xs mt-6">
            Sistem Informasi Unit Kesehatan Sekolah &copy; 2026/2027
        </p>
    </div>

</body>
</html>
