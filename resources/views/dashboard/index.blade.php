@extends('layouts.app')

@section('title', 'Dashboard Statistik')
@section('page_title', 'Dashboard Statistik UKS')

@section('content')
@php
    $maxObatDigunakan = max(1, $topObat->max('total_digunakan') ?? 1);
    $barColors = ['bg-[#005A8D]', 'bg-[#48A800]', 'bg-[#0284C7]', 'bg-[#65A30D]', 'bg-slate-600'];
    $kategoriLabels = array_keys($kategoriCounts);
    $kategoriValues = array_values($kategoriCounts);
@endphp

<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
    <div class="xl:col-span-8 space-y-6">
        <div class="rounded-xl bg-white p-6 text-slate-900 border border-slate-200 border-t-4 border-t-[#005A8D]">
            <div class="space-y-3 max-w-xl">
                <div class="inline-flex items-center gap-2 text-xs font-medium text-[#005A8D] tabular-nums"
                     x-data="realtimeClock()"
                     x-init="start()">
                    <i class="fa-regular fa-calendar text-[#48A800]"></i>
                    <span x-text="heroDateTime">{{ now()->translatedFormat('d M Y, H:i:s') }} WITA</span>
                </div>

                <div>
                    <h2 class="text-2xl font-bold tracking-tight leading-tight text-slate-900">
                        Halo, {{ Auth::user()->name }}
                    </h2>
                    <p class="text-slate-600 text-xs sm:text-sm mt-1 leading-relaxed">
                        Ringkasan kunjungan siswa dan persediaan obat <span class="font-semibold text-[#005A8D]">Sigap</span><span class="font-semibold text-[#48A800]">UKS</span> hari ini.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    <a href="{{ route('kunjungans.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#005A8D] hover:bg-[#004670] text-white font-semibold text-xs transition-colors">
                        <i class="fa-solid fa-plus"></i>
                        <span>Catat Kunjungan</span>
                    </a>
                    <a href="{{ route('laporan.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#EEF8E6] hover:bg-[#dff1d2] text-[#3B8A00] border border-[#48A800]/25 font-semibold text-xs transition-colors">
                        <i class="fa-solid fa-file-pdf"></i>
                        <span>Rekap Laporan</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl p-5 border border-slate-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-slate-500">Kunjungan Hari Ini</span>
                    <a href="{{ route('kunjungans.index') }}" class="text-slate-400 hover:text-[#005A8D] transition-colors" title="Lihat Kunjungan">
                        <i class="fa-solid fa-ellipsis"></i>
                    </a>
                </div>
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-lg bg-[#E6F2F8] text-[#005A8D] flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-clipboard-user text-base"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-2xl font-bold text-slate-900 leading-none tabular-nums">{{ $kunjunganHariIni }}</h3>
                        <p class="text-xs text-slate-500 mt-1 truncate">Bulan ini: {{ $kunjunganBulanIni }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-5 border border-slate-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-slate-500">Total Kunjungan</span>
                    <a href="{{ route('siswas.index') }}" class="text-slate-400 hover:text-[#005A8D] transition-colors" title="Data Siswa">
                        <i class="fa-solid fa-ellipsis"></i>
                    </a>
                </div>
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-lg bg-[#EEF8E6] text-[#48A800] flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-notes-medical text-base"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-2xl font-bold text-slate-900 leading-none tabular-nums">{{ $totalKunjungan }}</h3>
                        <p class="text-xs text-slate-500 mt-1 truncate">{{ $totalSiswa }} siswa terdaftar</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-5 border border-slate-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-slate-500">Obat & P3K</span>
                    <a href="{{ route('obats.index') }}" class="text-slate-400 hover:text-[#005A8D] transition-colors" title="Data Obat">
                        <i class="fa-solid fa-ellipsis"></i>
                    </a>
                </div>
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-lg {{ $totalObatMenipis > 0 ? 'bg-amber-50 text-amber-600' : 'bg-[#E6F2F8] text-[#005A8D]' }} flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-pills text-base"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-2xl font-bold text-slate-900 leading-none tabular-nums">{{ $totalObat }}</h3>
                        <p class="text-xs mt-1 truncate {{ $totalObatMenipis > 0 ? 'text-amber-600 font-medium' : 'text-[#48A800] font-medium' }}">
                            {{ $totalObatMenipis > 0 ? $totalObatMenipis . ' stok menipis' : 'Semua stok aman' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="bg-white rounded-xl p-5 sm:p-6 border border-slate-200 flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-slate-800">Kategori Obat & P3K</h3>
                    <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-xs font-semibold tabular-nums">
                        {{ $totalObat }} item
                    </span>
                </div>

                <div class="flex items-center gap-5">
                    <div class="relative w-32 h-32 shrink-0">
                        <canvas id="kategoriDonutChart"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-xl font-bold text-slate-900 leading-none tabular-nums">{{ $totalObat }}</span>
                            <span class="text-[10px] font-semibold text-slate-400 mt-1">Jenis</span>
                        </div>
                    </div>

                    <div class="flex-1 space-y-2.5">
                        @forelse($kategoriCounts as $kategori => $jumlah)
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-600 truncate pr-2">{{ $kategori }}</span>
                            <span class="font-bold text-slate-900 tabular-nums">{{ $jumlah }}</span>
                        </div>
                        @empty
                        <p class="text-xs text-slate-400">Belum ada data kategori obat.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-5 sm:p-6 border border-slate-200 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-bold text-slate-800">Obat Sering Digunakan</h3>
                        <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-xs font-semibold tabular-nums">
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
                                <div class="h-full rounded-full {{ $barClass }}" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                        @empty
                        <p class="text-xs text-slate-400 text-center py-6">Belum ada data pemakaian obat.</p>
                        @endforelse
                    </div>
                </div>

                <a href="{{ route('obats.index') }}"
                   class="mt-5 w-full py-2.5 px-4 rounded-lg border border-slate-200 hover:border-[#005A8D] hover:text-[#005A8D] text-xs font-semibold text-slate-700 transition-colors flex items-center justify-center">
                    <span>Kelola Stok Obat</span>
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 sm:p-6 border border-slate-200">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Tren Kunjungan UKS (7 Hari Terakhir)</h3>
                    <p class="text-xs text-slate-500">Jumlah siswa yang berkunjung ke UKS per hari</p>
                </div>
                <span class="w-9 h-9 rounded-lg bg-[#E6F2F8] text-[#005A8D] flex items-center justify-center text-sm">
                    <i class="fa-solid fa-chart-line"></i>
                </span>
            </div>
            <div class="h-56 relative">
                <canvas id="kunjunganChart"></canvas>
            </div>
        </div>
    </div>

    <div class="xl:col-span-4 space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="bg-slate-50 border-b border-slate-200 px-5 py-3.5 flex items-center justify-between">
                <span class="text-xs font-bold text-slate-700">Profil Petugas</span>
                @if(Auth::user()->isAdmin())
                <a href="{{ route('users.index') }}" class="text-xs font-semibold text-[#005A8D] hover:underline">
                    Kelola
                </a>
                @endif
            </div>

            <div class="p-5">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-xl bg-[#E6F2F8] border border-[#005A8D]/20 text-[#005A8D] flex items-center justify-center text-lg font-bold shrink-0">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-base font-bold text-slate-900 truncate">{{ Auth::user()->name }}</h4>
                        <p class="text-xs font-semibold text-[#48A800] capitalize mt-0.5">{{ Auth::user()->role }} UKS</p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2 mt-5 pt-4 border-t border-slate-100 text-center">
                    <div>
                        <p class="text-[11px] text-slate-500">Data Siswa</p>
                        <p class="text-sm font-bold text-slate-900 mt-0.5 tabular-nums">{{ $totalSiswa }}</p>
                    </div>
                    <div class="border-x border-slate-100">
                        <p class="text-[11px] text-slate-500">Jenis Obat</p>
                        <p class="text-sm font-bold text-slate-900 mt-0.5 tabular-nums">{{ $totalObat }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-500">Hari Ini</p>
                        <p class="text-sm font-bold text-[#005A8D] mt-0.5 tabular-nums">{{ $kunjunganHariIni }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden"
             x-data="realtimeClock()"
             x-init="start()">
            <div class="bg-slate-50 border-b border-slate-200 px-5 py-3.5 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-700">Kalender UKS</span>
                    <span class="text-xs font-mono text-[#005A8D] font-semibold tabular-nums" x-text="liveTime">{{ now()->format('H:i:s') }}</span>
                </div>
                <span class="text-xs font-semibold text-slate-600" x-text="monthYear">
                    {{ now()->translatedFormat('F Y') }}
                </span>
            </div>

            <div class="px-4 py-3.5 bg-slate-50/50 border-b border-slate-200">
                <div class="grid grid-cols-7 gap-1 text-center">
                    <template x-for="day in weekDays" :key="day.key">
                        <div class="py-2 rounded-lg flex flex-col items-center justify-center transition-colors"
                             :class="day.isToday ? 'bg-[#005A8D] text-white' : 'text-slate-600'">
                            <span class="text-[10px] font-semibold"
                                  :class="day.isToday ? 'text-sky-100' : 'text-slate-400'"
                                  x-text="day.name"></span>
                            <span class="text-xs font-bold mt-1 tabular-nums" x-text="day.date"></span>
                        </div>
                    </template>
                </div>
            </div>

            <div class="p-5">
                <div class="flex items-center justify-between mb-3.5">
                    <span class="text-xs font-semibold text-slate-500" x-text="fullToday + ' • Terbaru'">
                        {{ now()->translatedFormat('d F Y') }} &bull; Terbaru
                    </span>
                    <a href="{{ route('kunjungans.index') }}" class="text-xs font-semibold text-[#005A8D] hover:underline">
                        Lihat Semua
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($kunjunganTerbaru as $kunjungan)
                    <a href="{{ route('kunjungans.show', $kunjungan) }}"
                       class="flex items-start gap-3 p-2 -mx-2 rounded-lg hover:bg-slate-50 transition-colors">
                        <span class="text-[11px] font-mono text-slate-400 w-11 shrink-0 pt-0.5 tabular-nums">
                            {{ $kunjungan->tanggal_kunjungan->format('H:i') }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold text-slate-900 truncate">{{ $kunjungan->siswa->nama ?? '-' }}</p>
                            <p class="text-[11px] text-slate-500 truncate mt-0.5">
                                {{ $kunjungan->obat->nama_obat ?? '-' }} ({{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan ?? '' }})
                            </p>
                        </div>
                    </a>
                    @empty
                    <p class="text-xs text-slate-400 text-center py-6">Belum ada kunjungan tercatat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function realtimeClock() {
    const hari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
    const bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const bulanPendek = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    return {
        heroDateTime: '',
        liveTime: '',
        monthYear: '',
        fullToday: '',
        weekDays: [],
        start() {
            this.tick();
            setInterval(() => this.tick(), 1000);
        },
        tick() {
            const now = new Date();
            const pad = (n) => String(n).padStart(2, '0');
            const hh = pad(now.getHours());
            const mm = pad(now.getMinutes());
            const ss = pad(now.getSeconds());

            this.liveTime = `${hh}:${mm}:${ss}`;
            this.heroDateTime = `${pad(now.getDate())} ${bulanPendek[now.getMonth()]} ${now.getFullYear()}, ${hh}:${mm}:${ss} WITA`;
            this.monthYear = `${bulan[now.getMonth()]} ${now.getFullYear()}`;
            this.fullToday = `${pad(now.getDate())} ${bulan[now.getMonth()]} ${now.getFullYear()}`;

            const startOfWeek = new Date(now);
            startOfWeek.setDate(now.getDate() - now.getDay());
            const days = [];
            for (let i = 0; i < 7; i++) {
                const d = new Date(startOfWeek);
                d.setDate(startOfWeek.getDate() + i);
                days.push({
                    key: `${d.getFullYear()}-${d.getMonth()}-${d.getDate()}`,
                    name: hari[i],
                    date: d.getDate(),
                    isToday: d.toDateString() === now.toDateString(),
                });
            }
            this.weekDays = days;
        }
    };
}

document.addEventListener('DOMContentLoaded', () => {
    const donutEl = document.getElementById('kategoriDonutChart');
    if (donutEl) {
        new Chart(donutEl, {
            type: 'doughnut',
            data: {
                labels: @json($kategoriLabels),
                datasets: [{
                    data: @json($kategoriValues),
                    backgroundColor: ['#005A8D', '#48A800', '#0284C7', '#65A30D', '#64748B'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: { legend: { display: false } }
            }
        });
    }

    const lineEl = document.getElementById('kunjunganChart');
    if (lineEl) {
        new Chart(lineEl, {
            type: 'line',
            data: {
                labels: @json($chartDates),
                datasets: [{
                    label: 'Kunjungan',
                    data: @json($chartTotals),
                    borderColor: '#005A8D',
                    backgroundColor: 'rgba(0, 90, 141, 0.10)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                    pointRadius: 3.5,
                    pointBackgroundColor: '#48A800',
                    pointBorderColor: '#005A8D',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
</script>
@endpush
