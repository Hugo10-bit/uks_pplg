@extends('layouts.app')

@section('title', 'Dashboard Statistik')
@section('page_title', 'Dashboard Statistik UKS')

@section('content')
@php
    $kembaliCount = $statusCounts['Kembali ke Kelas'] ?? 0;
    $istirahatCount = $statusCounts['Istirahat di UKS'] ?? 0;
    $dirujukCount = $statusCounts['Dirujuk'] ?? 0;
    $pulangCount = $statusCounts['Pulang'] ?? 0;
    $totalStatus = max(1, $kembaliCount + $istirahatCount + $dirujukCount + $pulangCount);
    $persenKembali = $totalKunjungan > 0 ? round(($kembaliCount / $totalStatus) * 100) : 0;

    $maxObatDigunakan = max(1, $topObat->max('total_digunakan') ?? 1);
    $barColors = ['bg-[#5B5CE6]', 'bg-[#FF8A7A]', 'bg-[#E866D0]', 'bg-[#10B981]', 'bg-[#3B82F6]'];
    $dotColors = [
        'Kembali ke Kelas' => 'bg-emerald-500',
        'Istirahat di UKS' => 'bg-amber-500',
        'Dirujuk' => 'bg-purple-500',
        'Pulang' => 'bg-rose-500',
    ];

    $startOfWeek = \Carbon\Carbon::now()->startOfWeek(\Carbon\Carbon::SUNDAY);
    $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
@endphp

<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

    <!-- ==================== LEFT MAIN COLUMN (8/12) ==================== -->
    <div class="xl:col-span-8 space-y-6">

        <!-- 1. Medcare Blue Hero Greeting Banner -->
        <div class="rounded-3xl bg-gradient-to-r from-[#3B63F6] via-[#466DF8] to-[#5A81FF] p-6 sm:p-7 text-white relative overflow-hidden shadow-lg shadow-blue-600/20">
            <!-- Decorative Floating Medical Icons -->
            <div class="pointer-events-none select-none hidden sm:block">
                <i class="fa-solid fa-pills absolute top-5 right-52 text-white/15 text-xl -rotate-12"></i>
                <i class="fa-solid fa-bandage absolute bottom-6 right-56 text-white/15 text-lg rotate-45"></i>
                <i class="fa-solid fa-heart-pulse absolute top-6 right-12 text-white/20 text-2xl"></i>
                <i class="fa-solid fa-capsules absolute bottom-5 right-10 text-white/15 text-lg -rotate-45"></i>
                <div class="w-44 h-44 rounded-full bg-white/10 absolute -bottom-16 -right-10 blur-xl"></div>
            </div>

            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div class="space-y-3 max-w-lg">
                    <!-- Date & Time Pill (Real-Time Live Clock) -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/20 backdrop-blur-sm text-[11px] font-semibold tracking-wide tabular-nums"
                         x-data="realtimeClock()"
                         x-init="start()">
                        <i class="fa-regular fa-calendar"></i>
                        <span x-text="heroDateTime">{{ now()->translatedFormat('d M Y, H:i:s') }} WITA</span>
                    </div>

                    <div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">
                            Halo, {{ Auth::user()->name }}!
                        </h2>
                        <p class="text-blue-100 text-xs sm:text-sm mt-1 leading-relaxed">
                            Semoga harimu menyenangkan — Sistem Informasi UKS SMK Telkom Banjarbaru.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5 pt-1">
                        <a href="{{ route('kunjungans.create') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white text-[#3B63F6] hover:bg-blue-50 font-bold text-xs shadow-sm transition">
                            <i class="fa-solid fa-plus"></i>
                            <span>Catat Kunjungan</span>
                        </a>
                        <a href="{{ route('laporan.index') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/25 font-semibold text-xs transition">
                            <i class="fa-solid fa-file-pdf"></i>
                            <span>Rekap Laporan</span>
                        </a>
                    </div>
                </div>

                <!-- Right Medical Badge Illustration -->
                <div class="hidden sm:flex items-center justify-center shrink-0 pr-2">
                    <div class="w-28 h-28 rounded-3xl bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center shadow-inner relative">
                        <i class="fa-solid fa-user-doctor text-5xl text-white drop-shadow"></i>
                        <span class="absolute -bottom-2 -right-2 w-9 h-9 rounded-xl bg-emerald-400 text-white flex items-center justify-center shadow-md border-2 border-[#4C73FA]">
                            <i class="fa-solid fa-notes-medical text-sm"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Three Metric Cards with Mini Sparklines -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Card 1: Kunjungan Hari Ini -->
            <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kunjungan Hari Ini</span>
                    <a href="{{ route('kunjungans.index') }}" class="text-slate-300 hover:text-[#3B63F6] transition" title="Lihat Kunjungan">
                        <i class="fa-solid fa-ellipsis"></i>
                    </a>
                </div>
                <div class="flex items-center gap-3.5">
                    <div class="w-16 h-12 rounded-2xl bg-rose-50/70 flex items-center justify-center shrink-0 p-1.5">
                        <svg viewBox="0 0 64 32" class="w-full h-full overflow-visible">
                            <path d="M2 24 C 14 22, 18 6, 30 8 C 42 10, 46 24, 62 18" fill="none" stroke="#F43F5E" stroke-width="2.5" stroke-linecap="round"/>
                            <circle cx="62" cy="18" r="2.5" fill="#F43F5E"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-2xl font-extrabold text-slate-800 leading-none tabular-nums">{{ $kunjunganHariIni }}</h3>
                        <p class="text-[11px] text-slate-500 mt-1 truncate">kunjungan siswa</p>
                        <span class="inline-block mt-1.5 px-2 py-0.5 rounded-md bg-rose-50 text-rose-600 text-[10px] font-bold tabular-nums">
                            Bulan ini: {{ $kunjunganBulanIni }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Card 2: Total Kunjungan -->
            <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Kunjungan</span>
                    <a href="{{ route('siswas.index') }}" class="text-slate-300 hover:text-[#3B63F6] transition" title="Data Siswa">
                        <i class="fa-solid fa-ellipsis"></i>
                    </a>
                </div>
                <div class="flex items-center gap-3.5">
                    <div class="w-16 h-12 rounded-2xl bg-emerald-50/70 flex items-center justify-center shrink-0 p-1.5">
                        <svg viewBox="0 0 64 32" class="w-full h-full overflow-visible">
                            <path d="M2 18 C 16 26, 34 26, 48 16 C 54 12, 58 8, 62 5" fill="none" stroke="#10B981" stroke-width="2.5" stroke-linecap="round"/>
                            <circle cx="62" cy="5" r="2.5" fill="#10B981"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-2xl font-extrabold text-slate-800 leading-none tabular-nums">{{ $totalKunjungan }}</h3>
                        <p class="text-[11px] text-slate-500 mt-1 truncate">riwayat tercatat</p>
                        <span class="inline-block mt-1.5 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[10px] font-bold tabular-nums">
                            {{ $totalSiswa }} siswa aktif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Card 3: Data Obat & P3K -->
            <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Obat & P3K</span>
                    <a href="{{ route('obats.index') }}" class="text-slate-300 hover:text-[#3B63F6] transition" title="Data Obat">
                        <i class="fa-solid fa-ellipsis"></i>
                    </a>
                </div>
                <div class="flex items-center gap-3.5">
                    <div class="w-16 h-12 rounded-2xl bg-blue-50/80 flex items-center justify-center shrink-0 p-1.5">
                        <svg viewBox="0 0 64 32" class="w-full h-full overflow-visible">
                            <path d="M2 16 L 62 16" fill="none" stroke="#3B63F6" stroke-width="2.5" stroke-linecap="round"/>
                            <circle cx="62" cy="16" r="2.5" fill="#3B63F6"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-2xl font-extrabold text-slate-800 leading-none tabular-nums">{{ $totalObat }}</h3>
                        <p class="text-[11px] text-slate-500 mt-1 truncate">item inventaris</p>
                        <span class="inline-block mt-1.5 px-2 py-0.5 rounded-md {{ $totalObatMenipis > 0 ? 'bg-amber-50 text-amber-700' : 'bg-blue-50 text-[#3B63F6]' }} text-[10px] font-bold tabular-nums">
                            {{ $totalObatMenipis > 0 ? $totalObatMenipis . ' stok menipis' : 'Stok aman' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Middle Analytics Row: Status Donut + Top Obat Progress Bars -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Status Kunjungan (Donut Chart) -->
            <div class="bg-white rounded-3xl p-5 sm:p-6 shadow-sm border border-slate-100 flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider">Status Kunjungan</h3>
                    <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-[#3B63F6] text-[11px] font-bold">
                        Total: {{ $totalKunjungan }}
                    </span>
                </div>

                <div class="flex items-center gap-5">
                    <!-- Donut Chart with Center Label -->
                    <div class="relative w-32 h-32 shrink-0">
                        <canvas id="statusDonutChart"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-xl font-extrabold text-slate-800 leading-none tabular-nums">{{ $persenKembali }}%</span>
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mt-1">Pulih</span>
                        </div>
                    </div>

                    <!-- Breakdown List -->
                    <div class="flex-1 space-y-2.5">
                        <div>
                            <div class="flex items-baseline gap-2">
                                <span class="text-lg font-extrabold text-slate-800 leading-none tabular-nums">{{ $kembaliCount }}</span>
                                <span class="w-2 h-2 rounded-full bg-[#5B5CE6]"></span>
                            </div>
                            <p class="text-[11px] text-slate-500">Kembali ke Kelas</p>
                        </div>
                        <div>
                            <div class="flex items-baseline gap-2">
                                <span class="text-lg font-extrabold text-slate-800 leading-none tabular-nums">{{ $istirahatCount }}</span>
                                <span class="w-2 h-2 rounded-full bg-[#FF8A7A]"></span>
                            </div>
                            <p class="text-[11px] text-slate-500">Istirahat di UKS</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div>
                                <div class="flex items-baseline gap-1.5">
                                    <span class="text-base font-extrabold text-slate-800 leading-none tabular-nums">{{ $dirujukCount }}</span>
                                    <span class="w-2 h-2 rounded-full bg-[#E866D0]"></span>
                                </div>
                                <p class="text-[10px] text-slate-500">Dirujuk</p>
                            </div>
                            <div>
                                <div class="flex items-baseline gap-1.5">
                                    <span class="text-base font-extrabold text-slate-800 leading-none tabular-nums">{{ $pulangCount }}</span>
                                    <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                                </div>
                                <p class="text-[10px] text-slate-500">Pulang</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Obat Sering Digunakan (Horizontal Progress Bars) -->
            <div class="bg-white rounded-3xl p-5 sm:p-6 shadow-sm border border-slate-100 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider">Obat Sering Digunakan</h3>
                        <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-[#3B63F6] text-[11px] font-bold">
                            Top {{ $topObat->count() }}
                        </span>
                    </div>

                    <div class="space-y-3.5">
                        @forelse($topObat->take(4) as $index => $item)
                        @php
                            $pct = min(100, round(($item->total_digunakan / $maxObatDigunakan) * 100));
                            $barClass = $barColors[$index % count($barColors)];
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="font-semibold text-slate-700 truncate pr-2">{{ $item->obat->nama_obat ?? 'Obat' }}</span>
                                <span class="font-bold text-slate-800 shrink-0 tabular-nums">{{ $item->total_digunakan }} {{ $item->obat->satuan ?? 'pcs' }}</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full {{ $barClass }} transition-all duration-500" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                        @empty
                        <p class="text-xs text-slate-400 text-center py-6">Belum ada data pemakaian obat.</p>
                        @endforelse
                    </div>
                </div>

                <a href="{{ route('obats.index') }}"
                   class="mt-5 w-full py-2.5 px-4 rounded-2xl border-2 border-dashed border-slate-200 hover:border-[#3B63F6] hover:bg-blue-50/40 text-xs font-bold text-slate-600 hover:text-[#3B63F6] transition flex items-center justify-center gap-1.5">
                    <span>Kelola Stok Obat</span>
                    <i class="fa-solid fa-plus text-[10px]"></i>
                </a>
            </div>
        </div>

        <!-- 4. Tren Kunjungan 7 Hari Terakhir -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Tren Kunjungan UKS (7 Hari Terakhir)</h3>
                    <p class="text-xs text-slate-500">Grafik jumlah siswa yang berkunjung ke UKS setiap hari</p>
                </div>
                <span class="w-9 h-9 rounded-xl bg-blue-50 text-[#3B63F6] flex items-center justify-center text-sm">
                    <i class="fa-solid fa-chart-line"></i>
                </span>
            </div>
            <div class="h-56 relative">
                <canvas id="kunjunganChart"></canvas>
            </div>
        </div>

    </div>

    <!-- ==================== RIGHT PANEL COLUMN (4/12) ==================== -->
    <div class="xl:col-span-4 space-y-6">

        <!-- 1. PROFIL SAYA Card -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="bg-[#3B63F6] px-5 py-3.5 flex items-center justify-between text-white">
                <span class="text-xs font-bold uppercase tracking-wider">Profil Saya</span>
                @if(Auth::user()->isAdmin())
                <a href="{{ route('users.index') }}" class="w-7 h-7 rounded-lg bg-white/20 hover:bg-white/30 flex items-center justify-center transition" title="Kelola Pengguna">
                    <i class="fa-solid fa-pen text-[11px]"></i>
                </a>
                @else
                <span class="w-7 h-7 rounded-lg bg-white/20 flex items-center justify-center">
                    <i class="fa-solid fa-user-check text-[11px]"></i>
                </span>
                @endif
            </div>

            <div class="p-5">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-100 to-indigo-100 border-2 border-blue-200 text-[#3B63F6] flex items-center justify-center text-xl font-extrabold shrink-0">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-base font-bold text-slate-900 truncate">{{ Auth::user()->name }}</h4>
                        <p class="text-[11px] font-bold text-[#3B63F6] uppercase tracking-wide mt-0.5">{{ Auth::user()->role }} UKS</p>
                        <p class="text-xs text-slate-500 mt-1 flex items-center gap-1.5 truncate">
                            <i class="fa-solid fa-location-dot text-[#3B63F6] text-[11px]"></i>
                            <span>SMK Telkom Banjarbaru</span>
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2 mt-5 pt-4 border-t border-slate-100 text-center">
                    <div>
                        <p class="text-[10px] text-slate-400 font-medium">Data Siswa</p>
                        <p class="text-sm font-extrabold text-slate-800 mt-0.5 tabular-nums">{{ $totalSiswa }}</p>
                    </div>
                    <div class="border-x border-slate-100">
                        <p class="text-[10px] text-slate-400 font-medium">Jenis Obat</p>
                        <p class="text-sm font-extrabold text-slate-800 mt-0.5 tabular-nums">{{ $totalObat }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 font-medium">Hari Ini</p>
                        <p class="text-sm font-extrabold text-[#3B63F6] mt-0.5 tabular-nums">{{ $kunjunganHariIni }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. KALENDER & KUNJUNGAN TERBARU Card (Real-Time) -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden"
             x-data="realtimeClock()"
             x-init="start()">
            <div class="bg-[#3B63F6] px-5 py-3.5 flex items-center justify-between text-white">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider">Kalender UKS</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-400/25 text-emerald-100 text-[10px] font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
                        <span class="tabular-nums" x-text="liveTime">{{ now()->format('H:i:s') }}</span>
                    </span>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-white/20 text-[11px] font-semibold" x-text="monthYear">
                    {{ now()->translatedFormat('F Y') }}
                </span>
            </div>

            <!-- 7-Day Week Strip (Real-Time) -->
            <div class="px-4 py-4 bg-[#F7F9FF] border-b border-slate-100">
                <div class="grid grid-cols-7 gap-1 text-center">
                    <template x-for="day in weekDays" :key="day.key">
                        <div class="py-2 rounded-2xl flex flex-col items-center justify-center transition"
                             :class="day.isToday ? 'bg-[#3B63F6] text-white shadow-md shadow-blue-500/30' : 'text-slate-600'">
                            <span class="text-[10px] font-semibold"
                                  :class="day.isToday ? 'text-blue-100' : 'text-slate-400'"
                                  x-text="day.name"></span>
                            <span class="text-xs font-extrabold mt-1 tabular-nums" x-text="day.date"></span>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Timeline Riwayat Kunjungan Terbaru -->
            <div class="p-5">
                <div class="flex items-center justify-between mb-3.5">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider" x-text="fullToday + ' • Terbaru'">
                        {{ now()->translatedFormat('d F Y') }} &bull; Terbaru
                    </span>
                    <a href="{{ route('kunjungans.index') }}" class="text-[11px] font-bold text-[#3B63F6] hover:underline">
                        Semua &rarr;
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($kunjunganTerbaru as $kunjungan)
                    @php
                        $dotClass = $dotColors[$kunjungan->status] ?? 'bg-blue-500';
                    @endphp
                    <a href="{{ route('kunjungans.show', $kunjungan) }}"
                       class="flex items-start gap-3 p-2 -mx-2 rounded-xl hover:bg-slate-50 transition group">
                        <span class="text-[11px] font-semibold text-slate-400 w-11 shrink-0 pt-0.5 tabular-nums">
                            {{ $kunjungan->tanggal_kunjungan->format('H:i') }}
                        </span>
                        <span class="w-2 h-2 rounded-full {{ $dotClass }} mt-1.5 shrink-0 ring-4 ring-slate-50 group-hover:ring-white"></span>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-bold text-slate-800 group-hover:text-[#3B63F6] truncate transition">
                                {{ $kunjungan->siswa->nama ?? 'Siswa' }}
                                <span class="font-medium text-slate-400">({{ $kunjungan->siswa->kelas ?? '-' }})</span>
                            </p>
                            <p class="text-[11px] text-slate-500 truncate mt-0.5">
                                {{ $kunjungan->keluhan }}
                            </p>
                        </div>
                    </a>
                    @empty
                    <div class="text-center py-6 text-slate-400">
                        <i class="fa-solid fa-notes-medical text-2xl mb-1.5 block text-slate-300"></i>
                        <p class="text-xs">Belum ada kunjungan tercatat.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    function realtimeClock() {
        const dayShort = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        const dayLong = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const monthShort = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const monthLong = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        const pad = (n) => String(n).padStart(2, '0');

        return {
            heroDateTime: '',
            liveTime: '',
            monthYear: '',
            fullToday: '',
            weekDays: [],
            timer: null,
            update() {
                const now = new Date();
                const d = now.getDate();
                const m = now.getMonth();
                const y = now.getFullYear();
                const hh = pad(now.getHours());
                const mm = pad(now.getMinutes());
                const ss = pad(now.getSeconds());

                this.liveTime = `${hh}:${mm}:${ss}`;
                this.heroDateTime = `${pad(d)} ${monthShort[m]} ${y}, ${hh}:${mm}:${ss} WITA`;
                this.monthYear = `${monthLong[m]} ${y}`;
                this.fullToday = `${dayLong[now.getDay()]}, ${d} ${monthLong[m]} ${y}`;

                // Hitung minggu berjalan (Minggu s/d Sabtu)
                const startOfWeek = new Date(now);
                startOfWeek.setDate(now.getDate() - now.getDay());

                const days = [];
                for (let i = 0; i < 7; i++) {
                    const cur = new Date(startOfWeek);
                    cur.setDate(startOfWeek.getDate() + i);
                    days.push({
                        key: `${cur.getFullYear()}-${cur.getMonth()}-${cur.getDate()}`,
                        name: dayShort[cur.getDay()],
                        date: pad(cur.getDate()),
                        isToday: cur.getDate() === d && cur.getMonth() === m && cur.getFullYear() === y
                    });
                }
                this.weekDays = days;
            },
            start() {
                this.update();
                this.timer = setInterval(() => this.update(), 1000);
            }
        };
    }

    document.addEventListener('DOMContentLoaded', function () {
        // 1. Status Kunjungan Doughnut Chart
        const donutCtx = document.getElementById('statusDonutChart').getContext('2d');
        const statusData = [{{ $kembaliCount }}, {{ $istirahatCount }}, {{ $dirujukCount }}, {{ $pulangCount }}];
        const hasStatusData = statusData.some(v => v > 0);

        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Kembali ke Kelas', 'Istirahat di UKS', 'Dirujuk', 'Pulang'],
                datasets: [{
                    data: hasStatusData ? statusData : [1],
                    backgroundColor: hasStatusData
                        ? ['#5B5CE6', '#FF8A7A', '#E866D0', '#10B981']
                        : ['#E2E8F0'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '74%',
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: hasStatusData }
                }
            }
        });

        // 2. Tren Kunjungan 7 Hari Terakhir Line Chart
        const ctx = document.getElementById('kunjunganChart').getContext('2d');
        const labels = @json($chartDates);
        const dataTotals = @json($chartTotals);

        const gradient = ctx.createLinearGradient(0, 0, 0, 220);
        gradient.addColorStop(0, 'rgba(59, 99, 246, 0.22)');
        gradient.addColorStop(1, 'rgba(59, 99, 246, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Kunjungan Siswa',
                    data: dataTotals,
                    borderColor: '#3B63F6',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#3B63F6',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' siswa berkunjung';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0,
                            color: '#94A3B8',
                            font: { size: 11 }
                        },
                        grid: { color: '#F1F5F9' },
                        border: { display: false }
                    },
                    x: {
                        ticks: {
                            color: '#94A3B8',
                            font: { size: 11 }
                        },
                        grid: { display: false },
                        border: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush
