<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — SigapUKS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sigapuks.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @view-transition { navigation: auto; }
        html {
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }
        [x-cloak] { display: none !important; }
        ::selection { background-color: #e6f2f8; color: #005A8D; }
        input, textarea, select { caret-color: #005A8D; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f8fafc; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        #nav-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 2.5px;
            width: 0;
            background: linear-gradient(90deg, #005A8D, #48A800);
            z-index: 70;
            opacity: 0;
            transition: width 0.25s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
            pointer-events: none;
        }
        #nav-progress.active {
            opacity: 1;
            width: 78%;
        }

        @keyframes pageFadeIn {
            from {
                opacity: 0;
                transform: translateY(6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .page-enter {
            animation: pageFadeIn 0.22s cubic-bezier(0.22, 1, 0.36, 1) both;
            view-transition-name: page-content;
            will-change: opacity, transform;
        }
        ::view-transition-old(page-content) {
            animation: 150ms cubic-bezier(0.4, 0, 1, 1) both fade-out;
        }
        ::view-transition-new(page-content) {
            animation: 220ms cubic-bezier(0.22, 1, 0.36, 1) both fade-in-up;
        }
        @keyframes fade-out {
            from { opacity: 1; transform: translateY(0); }
            to { opacity: 0; transform: translateY(-4px); }
        }
        @keyframes fade-in-up {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes toastShrink {
            from { width: 100%; }
            to { width: 0%; }
        }
        .toast-progress {
            animation: toastShrink 6.5s linear forwards;
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .page-enter,
            ::view-transition-old(page-content),
            ::view-transition-new(page-content) {
                animation: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased"
      x-data="{
          sidebarOpen: false,
          logoutModal: false,
          saveModal: false,
          saveMessage: 'Apakah Anda yakin ingin menyimpan perubahan data ini? Pastikan seluruh data yang diubah sudah benar.',
          pendingForm: null,
          openSaveModal(form, message) {
              this.pendingForm = form;
              this.saveMessage = message || 'Apakah Anda yakin ingin menyimpan perubahan data ini? Pastikan seluruh data yang diubah sudah benar.';
              this.saveModal = true;
          },
          submitPendingForm() {
              if (this.pendingForm) {
                  const targetForm = this.pendingForm;
                  targetForm.dataset.confirmed = 'true';
                  this.saveModal = false;
                  window.dispatchEvent(new CustomEvent('action-delay', {
                      detail: {
                          form: targetForm,
                          title: 'Menyimpan Perubahan...',
                          message: 'Sedang memperbarui data, mohon tunggu sebentar.'
                      }
                  }));
              }
          }
      }"
      @open-save-modal.window="openSaveModal($event.detail.form, $event.detail.message)"
      @action-delay.window="logoutModal = false; saveModal = false"
      @keydown.escape.window="logoutModal = false; saveModal = false">
    <div id="nav-progress" aria-hidden="true"></div>

    <!-- Global Floating Toast Notifications (Session + Dynamic Client Validation) -->
    <div class="fixed top-4 right-4 z-50 max-w-sm w-full space-y-2 pointer-events-none"
         x-data="{
             toasts: [],
             addToast(detail) {
                 const id = Date.now() + Math.random();
                 this.toasts.push({
                     id,
                     type: detail.type || 'success',
                     title: detail.title || (detail.type === 'error' ? 'Terjadi Kesalahan' : 'Berhasil'),
                     message: detail.message || ''
                 });
                 setTimeout(() => { this.removeToast(id); }, 5500);
             },
             removeToast(id) {
                 this.toasts = this.toasts.filter(t => t.id !== id);
             }
         }"
         @notify.window="addToast($event.detail)">

        <!-- Dynamic Client Toasts -->
        <template x-for="toast in toasts" :key="toast.id">
            <div role="alert"
                 class="pointer-events-auto flex items-start gap-3 p-4 rounded-xl bg-white shadow-lg text-slate-800 border"
                 :class="toast.type === 'error' ? 'border-rose-200' : 'border-emerald-200'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                     :class="toast.type === 'error' ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600'">
                    <i class="fa-solid" :class="toast.type === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check'"></i>
                </div>
                <div class="flex-1 text-xs leading-relaxed">
                    <p class="font-bold text-slate-900" x-text="toast.title"></p>
                    <p class="text-slate-600 mt-0.5" x-text="toast.message"></p>
                </div>
                <button type="button" @click="removeToast(toast.id)" class="text-slate-400 hover:text-slate-600 p-1" aria-label="Tutup notifikasi">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>
        </template>

        @if(session('success'))
        <div role="alert"
             class="pointer-events-auto rounded-2xl bg-white border border-emerald-200 shadow-xl text-slate-800 overflow-hidden"
             x-data="{ show: true }"
             x-init="setTimeout(() => show = false, 6500)"
             x-show="show"
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="opacity-0 translate-y-2 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="flex items-start gap-3 p-4">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-circle-check text-base"></i>
                </div>
                <div class="flex-1 text-xs leading-relaxed">
                    <p class="font-bold text-slate-900">Berhasil!</p>
                    <p class="text-slate-600 mt-0.5">{{ session('success') }}</p>
                </div>
                <button type="button" @click="show = false" class="text-slate-400 hover:text-slate-600 p-1" aria-label="Tutup notifikasi">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>
            <div class="h-1 bg-emerald-100 w-full">
                <div class="h-full bg-emerald-500 toast-progress"></div>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div role="alert"
             class="pointer-events-auto flex items-start gap-3 p-4 rounded-xl bg-white border border-rose-200 shadow-lg text-slate-800"
             x-data="{ show: true }"
             x-init="setTimeout(() => show = false, 6000)"
             x-show="show"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <div class="flex-1 text-xs leading-relaxed">
                <p class="font-bold text-slate-900">Terjadi Kesalahan</p>
                <p class="text-slate-600 mt-0.5">{{ session('error') }}</p>
            </div>
            <button type="button" @click="show = false" class="text-slate-400 hover:text-slate-600 p-1" aria-label="Tutup notifikasi">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>
        @endif
    </div>

    <div class="min-h-screen flex flex-col">
        <nav class="bg-white border-b border-slate-200 sticky top-0 z-30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 shrink-0 focus-visible:outline-none">
                            <div class="w-10 h-10 rounded-lg bg-white border border-slate-200 overflow-hidden flex items-center justify-center shrink-0">
                                <img src="{{ asset('images/logo-sigapuks.png') }}" alt="Logo SigapUKS" class="w-full h-full object-contain scale-125">
                            </div>
                            <span class="font-extrabold text-base tracking-tight">
                                <span class="text-[#005A8D]">Sigap</span><span class="text-[#48A800]">UKS</span>
                            </span>
                        </a>

                        <div class="hidden md:flex md:items-stretch md:space-x-1 md:ml-8 h-16">
                            <a href="{{ route('dashboard') }}"
                               class="inline-flex items-center gap-2 px-3 pt-1 border-b-2 text-xs font-semibold transition-colors {{ request()->routeIs('dashboard') ? 'border-[#005A8D] text-[#005A8D]' : 'border-transparent text-slate-600 hover:text-[#005A8D] hover:border-slate-300' }}">
                                <i class="fa-solid fa-house text-[11px]"></i>
                                <span>Dashboard</span>
                            </a>

                            <a href="{{ route('kunjungans.index') }}"
                               class="inline-flex items-center gap-2 px-3 pt-1 border-b-2 text-xs font-semibold transition-colors {{ request()->routeIs('kunjungans.*') ? 'border-[#005A8D] text-[#005A8D]' : 'border-transparent text-slate-600 hover:text-[#005A8D] hover:border-slate-300' }}">
                                <i class="fa-solid fa-clipboard-user text-[11px]"></i>
                                <span>Kunjungan</span>
                            </a>

                            <a href="{{ route('siswas.index') }}"
                               class="inline-flex items-center gap-2 px-3 pt-1 border-b-2 text-xs font-semibold transition-colors {{ request()->routeIs('siswas.*') ? 'border-[#005A8D] text-[#005A8D]' : 'border-transparent text-slate-600 hover:text-[#005A8D] hover:border-slate-300' }}">
                                <i class="fa-solid fa-user-graduate text-[11px]"></i>
                                <span>Siswa</span>
                            </a>

                            <a href="{{ route('obats.index') }}"
                               class="inline-flex items-center gap-2 px-3 pt-1 border-b-2 text-xs font-semibold transition-colors {{ request()->routeIs('obats.*') ? 'border-[#005A8D] text-[#005A8D]' : 'border-transparent text-slate-600 hover:text-[#005A8D] hover:border-slate-300' }}">
                                <i class="fa-solid fa-pills text-[11px]"></i>
                                <span>Obat & P3K</span>
                            </a>

                            <a href="{{ route('laporan.index') }}"
                               class="inline-flex items-center gap-2 px-3 pt-1 border-b-2 text-xs font-semibold transition-colors {{ request()->routeIs('laporan.*') ? 'border-[#005A8D] text-[#005A8D]' : 'border-transparent text-slate-600 hover:text-[#005A8D] hover:border-slate-300' }}">
                                <i class="fa-solid fa-file-medical text-[11px]"></i>
                                <span>Laporan</span>
                            </a>

                            @if(Auth::user()->isAdmin())
                            <a href="{{ route('users.index') }}"
                               class="inline-flex items-center gap-2 px-3 pt-1 border-b-2 text-xs font-semibold transition-colors {{ request()->routeIs('users.*') ? 'border-[#005A8D] text-[#005A8D]' : 'border-transparent text-slate-600 hover:text-[#005A8D] hover:border-slate-300' }}">
                                <i class="fa-solid fa-users-gear text-[11px]"></i>
                                <span>Pengguna</span>
                            </a>
                            @endif
                        </div>
                    </div>

                    <div class="hidden md:flex md:items-center">
                        <div class="relative" x-data="{ profileOpen: false }" @keydown.escape.window="profileOpen = false">
                            <button type="button"
                                    @click="profileOpen = !profileOpen"
                                    class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-100 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600"
                                    :aria-expanded="profileOpen">
                                <div class="w-8 h-8 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 font-bold flex items-center justify-center text-[11px]">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </div>
                                <div class="text-left">
                                    <span class="block leading-tight text-slate-800">{{ Auth::user()->name }}</span>
                                    <span class="text-[11px] font-normal text-slate-500 capitalize">{{ Auth::user()->role }}</span>
                                </div>
                                <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform duration-200" :class="profileOpen ? 'rotate-180 text-[#2563EB]' : ''"></i>
                            </button>

                            <div x-show="profileOpen"
                                 x-cloak
                                 @click.away="profileOpen = false"
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                                 class="absolute right-0 mt-2 w-56 rounded-xl bg-white shadow-lg border border-slate-200 py-2 z-40">
                                <div class="px-4 py-2.5 border-b border-slate-100">
                                    <p class="text-xs font-bold text-slate-900 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-[11px] text-slate-500 capitalize mt-0.5">{{ Auth::user()->role }} UKS</p>
                                </div>
                                <div class="p-1.5">
                                    <button type="button"
                                            @click="profileOpen = false; logoutModal = true"
                                            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors">
                                        <i class="fa-solid fa-right-from-bracket w-4 text-center"></i>
                                        <span>Logout</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center md:hidden">
                        <button type="button"
                                @click="sidebarOpen = !sidebarOpen"
                                class="inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none transition-colors"
                                aria-label="Toggle navigasi">
                            <i class="fa-solid text-base" :class="sidebarOpen ? 'fa-xmark' : 'fa-bars'"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div x-show="sidebarOpen"
                 x-cloak
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 -translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-1"
                 class="md:hidden border-t border-slate-200 bg-white">
                <div class="pt-2 pb-3 space-y-1 px-3">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold {{ request()->routeIs('dashboard') ? 'bg-[#E6F2F8] text-[#005A8D]' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <i class="fa-solid fa-house w-4 text-center"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('kunjungans.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold {{ request()->routeIs('kunjungans.*') ? 'bg-[#E6F2F8] text-[#005A8D]' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <i class="fa-solid fa-clipboard-user w-4 text-center"></i>
                        <span>Data Kunjungan</span>
                    </a>
                    <a href="{{ route('siswas.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold {{ request()->routeIs('siswas.*') ? 'bg-[#E6F2F8] text-[#005A8D]' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <i class="fa-solid fa-user-graduate w-4 text-center"></i>
                        <span>Data Siswa</span>
                    </a>
                    <a href="{{ route('obats.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold {{ request()->routeIs('obats.*') ? 'bg-[#E6F2F8] text-[#005A8D]' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <i class="fa-solid fa-pills w-4 text-center"></i>
                        <span>Data Obat & P3K</span>
                    </a>
                    <a href="{{ route('laporan.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold {{ request()->routeIs('laporan.*') ? 'bg-[#E6F2F8] text-[#005A8D]' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <i class="fa-solid fa-file-medical w-4 text-center"></i>
                        <span>Rekap & Laporan</span>
                    </a>
                    @if(Auth::user()->isAdmin())
                    <a href="{{ route('users.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold {{ request()->routeIs('users.*') ? 'bg-[#E6F2F8] text-[#005A8D]' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <i class="fa-solid fa-users-gear w-4 text-center"></i>
                        <span>Kelola Pengguna</span>
                    </a>
                    @endif
                </div>

                <div class="pt-3 pb-3 border-t border-slate-200 px-4">
                    <div class="mb-2.5">
                        <p class="text-xs font-bold text-slate-900">{{ Auth::user()->name }}</p>
                        <p class="text-[11px] text-slate-500 capitalize">{{ Auth::user()->role }} UKS</p>
                    </div>
                    <button type="button"
                            @click="sidebarOpen = false; logoutModal = true"
                            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors">
                        <i class="fa-solid fa-right-from-bracket w-4 text-center"></i>
                        <span>Logout</span>
                    </button>
                </div>
            </div>
        </nav>

        <header class="bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                <h1 class="text-lg font-bold tracking-tight text-slate-900 leading-tight">
                    @yield('page_title', 'Sistem Informasi UKS')
                </h1>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto page-enter">
            @if($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900">
                <div class="flex items-center gap-2 mb-1.5 font-semibold text-xs">
                    <i class="fa-solid fa-circle-exclamation text-amber-600"></i>
                    <span>Mohon periksa kembali formulir Anda:</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-1 text-amber-800 pl-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-white border-t border-slate-200 py-4 px-6 text-center text-xs text-slate-500">
            <p>&copy; 2026/2027 <strong class="text-[#005A8D]">Sigap</strong><strong class="text-[#48A800]">UKS</strong> — Unit Kesehatan Sekolah.</p>
        </footer>
    </div>

    <!-- Modal Peringatan Konfirmasi Logout -->
    <div x-show="logoutModal"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         role="dialog"
         aria-modal="true"
         aria-labelledby="logout-modal-title">
        <div @click.away="logoutModal = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-slate-100 space-y-4">
            <div class="w-14 h-14 rounded-2xl bg-amber-50 border border-amber-200/80 text-amber-600 mx-auto flex items-center justify-center text-2xl">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div class="space-y-1.5">
                <h3 id="logout-modal-title" class="font-bold text-slate-900 text-base">Keluar dari Akun?</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Apakah Anda yakin ingin keluar dari akun <strong class="text-slate-800">{{ Auth::user()->name }}</strong>? Anda wajib login kembali untuk mengakses sistem.
                </p>
            </div>
            <div class="flex items-center justify-center gap-2.5 pt-2">
                <button type="button"
                        @click="logoutModal = false"
                        class="flex-1 py-2.5 px-4 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                    Batal
                </button>
                <form action="{{ route('logout') }}" method="POST" class="flex-1" @submit="logoutModal = false">
                    @csrf
                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold transition flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Ya, Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Pernyataan Konfirmasi Simpan Perubahan -->
    <div x-show="saveModal"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         role="dialog"
         aria-modal="true"
         aria-labelledby="save-modal-title">
        <div @click.away="saveModal = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-slate-100 space-y-4">
            <div class="w-14 h-14 rounded-2xl bg-blue-50 border border-blue-200/80 text-[#3B63F6] mx-auto flex items-center justify-center text-2xl">
                <i class="fa-solid fa-floppy-disk"></i>
            </div>
            <div class="space-y-1.5">
                <h3 id="save-modal-title" class="font-bold text-slate-900 text-base">Simpan Perubahan?</h3>
                <p class="text-xs text-slate-500 leading-relaxed" x-text="saveMessage"></p>
            </div>
            <div class="flex items-center justify-center gap-2.5 pt-2">
                <button type="button"
                        @click="saveModal = false"
                        class="flex-1 py-2.5 px-4 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                    Batal
                </button>
                <button type="button"
                        @click="submitPendingForm()"
                        class="flex-1 py-2.5 px-4 rounded-xl bg-[#3B63F6] hover:bg-[#2F52D9] text-white text-xs font-semibold shadow-md shadow-blue-600/20 transition flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-check"></i>
                    <span>Ya, Simpan</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Overlay Jeda Proses (Tambah / Simpan / Hapus / Logout) -->
    <div x-data="{ open: false, title: 'Memproses...', message: 'Mohon tunggu sebentar.' }"
         @action-delay.window="
             open = true;
             title = $event.detail.title || 'Memproses...';
             message = $event.detail.message || 'Mohon tunggu sebentar.';
             const form = $event.detail.form;
             setTimeout(() => {
                 if (form) {
                     form.dataset.delayed = 'true';
                     form.submit();
                 }
             }, 750);
         "
         x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/55 backdrop-blur-sm">
        <div class="bg-white rounded-xl max-w-xs w-full p-6 text-center shadow-xl border border-slate-200 space-y-3">
            <div class="w-12 h-12 rounded-xl bg-[#E6F2F8] text-[#005A8D] mx-auto flex items-center justify-center text-xl">
                <i class="fa-solid fa-spinner fa-spin"></i>
            </div>
            <div>
                <h4 class="font-bold text-slate-900 text-sm" x-text="title"></h4>
                <p class="text-xs text-slate-500 mt-1" x-text="message"></p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const navProgress = document.getElementById('nav-progress');
            if (navProgress) {
                document.querySelectorAll('a[href]').forEach(function (link) {
                    link.addEventListener('click', function (e) {
                        const href = link.getAttribute('href') || '';
                        if (
                            !href ||
                            href.startsWith('#') ||
                            href.startsWith('javascript:') ||
                            link.target === '_blank' ||
                            e.ctrlKey || e.metaKey || e.shiftKey || e.altKey
                        ) {
                            return;
                        }
                        navProgress.classList.add('active');
                    });
                });
            }

            // Auto-submit pencarian saat berhenti mengetik (debounce 350ms)
            document.querySelectorAll('input[data-auto-search]').forEach(function (input) {
                let timer = null;

                if (input.value && input.value.trim() !== '') {
                    const len = input.value.length;
                    input.focus();
                    try { input.setSelectionRange(len, len); } catch (_) {}
                }

                input.addEventListener('input', function () {
                    clearTimeout(timer);
                    timer = setTimeout(function () {
                        if (input.form) {
                            if (navProgress) navProgress.classList.add('active');
                            input.form.submit();
                        }
                    }, 350);
                });
            });

            document.querySelectorAll('form').forEach(function (form) {
                const method = (form.getAttribute('method') || 'GET').toUpperCase();
                if (method === 'GET') {
                    return;
                }

                form.addEventListener('submit', function (e) {
                    if (form.dataset.delayed === 'true') {
                        return;
                    }

                    // Jika form butuh konfirmasi simpan perubahan dan belum dikonfirmasi
                    if (form.hasAttribute('data-confirm-save') && form.dataset.confirmed !== 'true') {
                        e.preventDefault();
                        if (!form.reportValidity()) {
                            return;
                        }
                        window.dispatchEvent(new CustomEvent('open-save-modal', {
                            detail: {
                                form: form,
                                message: form.dataset.confirmMessage
                            }
                        }));
                        return;
                    }

                    // Jeda halus saat Tambah, Hapus, atau Logout
                    e.preventDefault();
                    if (!form.reportValidity()) {
                        return;
                    }

                    const methodInput = form.querySelector('input[name="_method"]');
                    const spoofedMethod = methodInput ? methodInput.value.toUpperCase() : '';
                    const actionUrl = form.getAttribute('action') || '';

                    let title = 'Menyimpan Data...';
                    let message = 'Sedang memproses penyimpanan data, mohon tunggu sebentar.';

                    if (actionUrl.includes('logout')) {
                        title = 'Keluar dari Akun...';
                        message = 'Menutup sesi Anda dengan aman...';
                    } else if (spoofedMethod === 'DELETE') {
                        title = 'Menghapus Data...';
                        message = 'Sedang menghapus data dari sistem...';
                    } else if (spoofedMethod === 'PUT' || spoofedMethod === 'PATCH') {
                        title = 'Menyimpan Perubahan...';
                        message = 'Sedang memperbarui data, mohon tunggu sebentar.';
                    }

                    window.dispatchEvent(new CustomEvent('action-delay', {
                        detail: { form: form, title: title, message: message }
                    }));
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
