@extends('layouts.app')

@section('title', 'Dashboard Statistik')
@section('page_title', 'Dashboard Statistik UKS')

@section('content')
<div class="space-y-6">

    <!-- Welcome Hero Banner -->
    <div class="p-6 rounded-2xl bg-gradient-to-r from-rose-600 via-rose-700 to-red-800 text-white shadow-xl shadow-rose-900/10 flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="space-y-1 z-10 text-center md:text-left">
            <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-white/20 text-white text-xs font-semibold uppercase tracking-wider backdrop-blur-sm mb-1">
                <i class="fa-solid fa-sparkles"></i>
                <span>Selamat Datang</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Halo, {{ Auth::user()->name }}! 👋</h2>
            <p class="text-rose-100 text-sm max-w-xl">
                Sistem Informasi Pengelolaan Kunjungan Siswa dan Pemberian Obat UKS SMK Telkom Banjarbaru. Pantau dan kelola layanan kesehatan siswa secara real-time.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2 z-10">
            <a href="{{ route('kunjungans.create') }}" class="px-4 py-2.5 rounded-xl bg-white text-rose-700 hover:bg-rose-50 font-bold text-sm shadow-md transition flex items-center gap-2">
                <i class="fa-solid fa-plus-circle text-rose-600"></i>
                <span>Catat Kunjungan</span>
            </a>
            <a href="{{ route('laporan.index') }}" class="px-4 py-2.5 rounded-xl bg-rose-800/80 hover:bg-rose-800 text-white border border-rose-500/40 font-semibold text-sm transition flex items-center gap-2">
                <i class="fa-solid fa-file-pdf"></i>
                <span>Rekap Laporan</span>
            </a>
        </div>
    </div>

    <!-- 4 Metrik Kartu Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <!-- Kunjungan Hari Ini -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kunjungan Hari Ini</p>
                    <h3 class="text-2xl font-bold text-slate-900 mt-1">{{ $kunjunganHariIni }}</h3>
                    <p class="text-[11px] text-emerald-600 font-medium mt-1 flex items-center gap-1">
                        <i class="fa-solid fa-calendar-day"></i>
                        <span>Bulan ini: {{ $kunjunganBulanIni }} siswa</span>
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-xl shadow-sm">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
            </div>
        </div>

        <!-- Total Seluruh Kunjungan -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Kunjungan</p>
                    <h3 class="text-2xl font-bold text-slate-900 mt-1">{{ $totalKunjungan }}</h3>
                    <p class="text-[11px] text-slate-500 mt-1 flex items-center gap-1">
                        <i class="fa-solid fa-clipboard-list"></i>
                        <span>Riwayat tercatat</span>
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl shadow-sm">
                    <i class="fa-solid fa-book-medical"></i>
                </div>
            </div>
        </div>

        <!-- Total Siswa -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Data Siswa</p>
                    <h3 class="text-2xl font-bold text-slate-900 mt-1">{{ $totalSiswa }}</h3>
                    <p class="text-[11px] text-slate-500 mt-1 flex items-center gap-1">
                        <i class="fa-solid fa-users"></i>
                        <span>Terdaftar aktif di sistem</span>
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl shadow-sm">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
            </div>
        </div>

        <!-- Total Obat & P3K -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Item Obat & P3K</p>
                    <h3 class="text-2xl font-bold text-slate-900 mt-1">{{ $totalObat }}</h3>
                    <p class="text-[11px] {{ $totalObatMenipis > 0 ? 'text-amber-600 font-semibold' : 'text-slate-500' }} mt-1 flex items-center gap-1">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span>{{ $totalObatMenipis }} item stok menipis</span>
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl shadow-sm">
                    <i class="fa-solid fa-pills"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Obat Menipis / Kadaluarsa Jika Ada -->
    @if($totalObatMenipis > 0 || $obatKadaluarsa->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @if($totalObatMenipis > 0)
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900">
            <div class="flex items-center gap-2 mb-2">
                <i class="fa-solid fa-boxes-stacked text-amber-600"></i>
                <h4 class="font-bold text-sm text-amber-800">Perhatian: Stok Obat Menipis (<= 5)</h4>
            </div>
            <div class="space-y-1.5 text-xs">
                @foreach($obatMenipis->take(3) as $om)
                <div class="flex items-center justify-between bg-white/70 px-3 py-1.5 rounded-lg border border-amber-200/50">
                    <span class="font-medium text-slate-800">{{ $om->nama_obat }}</span>
                    <span class="font-bold px-2 py-0.5 rounded text-[11px] {{ $om->stok == 0 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                        Sisa: {{ $om->stok }} {{ $om->satuan }}
                    </span>
                </div>
                @endforeach
            </div>
            <div class="mt-2 text-right">
                <a href="{{ route('obats.index', ['status_stok' => 'menipis']) }}" class="text-xs font-semibold text-amber-700 hover:text-amber-900 underline">
                    Lihat semua stok menipis &rarr;
                </a>
            </div>
        </div>
        @endif

        @if($obatKadaluarsa->count() > 0)
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900">
            <div class="flex items-center gap-2 mb-2">
                <i class="fa-solid fa-calendar-xmark text-rose-600"></i>
                <h4 class="font-bold text-sm text-rose-800">Peringatan: Obat Mendekati / Melewati Expired</h4>
            </div>
            <div class="space-y-1.5 text-xs">
                @foreach($obatKadaluarsa->take(3) as $ok)
                <div class="flex items-center justify-between bg-white/70 px-3 py-1.5 rounded-lg border border-rose-200/50">
                    <span class="font-medium text-slate-800">{{ $ok->nama_obat }}</span>
                    <span class="font-bold px-2 py-0.5 rounded text-[11px] {{ $ok->is_expired ? 'bg-rose-600 text-white' : 'bg-rose-100 text-rose-700' }}">
                        {{ $ok->is_expired ? 'Kadaluarsa: ' : 'Exp: ' }} {{ $ok->tanggal_kadaluarsa->format('d/m/Y') }}
                    </span>
                </div>
                @endforeach
            </div>
            <div class="mt-2 text-right">
                <a href="{{ route('obats.index', ['filter_kadaluarsa' => 'hampir_expired']) }}" class="text-xs font-semibold text-rose-700 hover:text-rose-900 underline">
                    Lihat semua obat expired &rarr;
                </a>
            </div>
        </div>
        @endif
    </div>
    @endif

    <!-- Grafik Tren & Top 5 Obat -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Grafik Kunjungan 7 Hari Terakhir -->
        <div class="lg:col-span-2 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-bold text-slate-800 text-base">Tren Kunjungan UKS (7 Hari Terakhir)</h3>
                    <p class="text-xs text-slate-500">Jumlah siswa yang datang berobat ke UKS</p>
                </div>
                <span class="p-2 rounded-lg bg-rose-50 text-rose-600 text-sm">
                    <i class="fa-solid fa-chart-line"></i>
                </span>
            </div>
            <div class="h-64 relative">
                <canvas id="kunjunganChart"></canvas>
            </div>
        </div>

        <!-- Top 5 Obat Terpopuler -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-slate-800 text-base">Obat Paling Sering Diberikan</h3>
                        <p class="text-xs text-slate-500">Akumulasi penggunaan obat di UKS</p>
                    </div>
                    <span class="p-2 rounded-lg bg-emerald-50 text-emerald-600 text-sm">
                        <i class="fa-solid fa-ranking-star"></i>
                    </span>
                </div>
                <div class="space-y-3">
                    @forelse($topObat as $index => $item)
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-full bg-rose-100 text-rose-700 font-bold text-xs flex items-center justify-center">
                                {{ $index + 1 }}
                            </span>
                            <div>
                                <h5 class="text-xs font-bold text-slate-800">{{ $item->obat->nama_obat ?? 'Obat' }}</h5>
                                <p class="text-[10px] text-slate-500">{{ $item->total_transaksi }}x transaksi diberikan</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-extrabold text-rose-600">{{ $item->total_digunakan }}</span>
                            <span class="text-[10px] text-slate-500">{{ $item->obat->satuan ?? 'pcs' }}</span>
                        </div>
                    </div>
                    @empty
                    <p class="text-xs text-slate-400 text-center py-8">Belum ada data pemakaian obat.</p>
                    @endforelse
                </div>
            </div>
            <div class="pt-4 border-t border-slate-100 mt-4 text-center">
                <a href="{{ route('obats.index') }}" class="text-xs font-semibold text-rose-600 hover:text-rose-700">
                    Kelola Stok Obat Lengkap &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Tabel 6 Kunjungan Terbaru -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="font-bold text-slate-900 text-base">Riwayat Kunjungan Terbaru</h3>
                <p class="text-xs text-slate-500">Daftar siswa yang baru saja berkunjung ke ruang UKS</p>
            </div>
            <a href="{{ route('kunjungans.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-600 hover:text-rose-700">
                <span>Lihat Seluruh Riwayat</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Siswa</th>
                        <th class="py-3 px-4">Kelas</th>
                        <th class="py-3 px-4">Keluhan</th>
                        <th class="py-3 px-4">Obat Diberikan</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($kunjunganTerbaru as $kunjungan)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">
                            <span class="font-semibold block text-slate-900">{{ $kunjungan->tanggal_kunjungan->format('d/m/Y') }}</span>
                            <span class="text-[10px] text-slate-400">{{ $kunjungan->tanggal_kunjungan->format('H:i') }} WITA</span>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-bold text-slate-900 block">{{ $kunjungan->siswa->nama ?? 'Siswa Tidak Ditemukan' }}</span>
                            <span class="text-[10px] text-slate-500 font-mono">NIS: {{ $kunjungan->siswa->nis ?? '-' }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">
                            <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-[11px] font-semibold text-slate-700">
                                {{ $kunjungan->siswa->kelas ?? '-' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 max-w-xs truncate" title="{{ $kunjungan->keluhan }}">
                            {{ $kunjungan->keluhan }}
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-medium text-slate-900">{{ $kunjungan->obat->nama_obat ?? '-' }}</span>
                            <span class="text-[11px] text-rose-600 font-semibold block">({{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan ?? 'pcs' }})</span>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @php
                                $statusClasses = [
                                    'Kembali ke Kelas' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'Istirahat di UKS' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'Dirujuk' => 'bg-purple-50 text-purple-700 border-purple-200',
                                    'Pulang' => 'bg-rose-50 text-rose-700 border-rose-200',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $statusClasses[$kunjungan->status] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ $kunjungan->status }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('kunjungans.show', $kunjungan) }}" class="p-1.5 rounded-lg text-slate-600 hover:text-rose-600 hover:bg-rose-50 transition" title="Lihat Detail">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </a>
                                <a href="{{ route('kunjungans.cetak-pdf', $kunjungan) }}" target="_blank" class="p-1.5 rounded-lg text-slate-600 hover:text-emerald-600 hover:bg-emerald-50 transition" title="Cetak Surat Resep PDF">
                                    <i class="fa-solid fa-print text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-400">
                            <i class="fa-solid fa-notes-medical text-3xl mb-2 text-slate-300 block"></i>
                            <span>Belum ada data riwayat kunjungan.</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('kunjunganChart').getContext('2d');
        const labels = @json($chartDates);
        const dataTotals = @json($chartTotals);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Kunjungan Siswa',
                    data: dataTotals,
                    borderColor: '#e11d48',
                    backgroundColor: 'rgba(225, 29, 72, 0.1)',
                    borderWidth: 3,
                    pointBackgroundColor: '#e11d48',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    fill: true,
                    tension: 0.35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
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
                            precision: 0
                        },
                        grid: {
                            color: '#f1f5f9'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
