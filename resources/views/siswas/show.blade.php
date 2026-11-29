@extends('layouts.app')

@section('title', 'Profil Rekam Medis: ' . $siswa->nama)
@section('page_title', 'Profil & Rekam Medis Siswa')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between">
        <a href="{{ route('siswas.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 transition shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Siswa</span>
        </a>

        <div class="flex items-center gap-2">
            <a href="{{ route('kunjungans.create', ['siswa_id' => $siswa->id]) }}" class="px-3.5 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs transition flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-notes-medical"></i>
                <span>Catat Kunjungan Siswa Ini</span>
            </a>
            <a href="{{ route('siswas.edit', $siswa) }}" class="px-3.5 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Ubah</span>
            </a>
        </div>
    </div>

    <!-- Student Info Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-rose-500 to-red-600 text-white font-extrabold text-2xl flex items-center justify-center shadow-lg shadow-rose-500/20">
                        {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 leading-tight">{{ $siswa->nama }}</h2>
                        <span class="text-xs font-mono text-slate-500 font-medium">NIS: {{ $siswa->nis }}</span>
                        <div class="mt-1">
                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold {{ $siswa->jenis_kelamin === 'Laki-laki' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-pink-50 text-pink-700 border border-pink-200' }}">
                                {{ $siswa->jenis_kelamin }}
                            </span>
                        </div>
                    </div>
                </div>

                @if($siswa->alergi && strtolower($siswa->alergi) !== 'tidak ada')
                <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                    <div class="flex items-center gap-2 font-bold mb-0.5">
                        <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                        <span>Peringatan Alergi:</span>
                    </div>
                    <p class="font-medium text-rose-700">{{ $siswa->alergi }}</p>
                </div>
                @endif

                <div class="space-y-3 pt-3 border-t border-slate-100 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Kelas</span>
                        <span class="font-bold text-slate-800">{{ $siswa->kelas }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Jurusan</span>
                        <span class="font-semibold text-slate-800 text-right max-w-[180px] truncate" title="{{ $siswa->jurusan }}">{{ $siswa->jurusan }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Golongan Darah</span>
                        <span class="font-bold px-2 py-0.5 rounded bg-rose-100 text-rose-800">{{ $siswa->golongan_darah ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Tanggal Lahir</span>
                        <span class="font-medium text-slate-800">{{ $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('d F Y') : '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Kontak / HP</span>
                        <span class="font-medium text-slate-800 font-mono">{{ $siswa->no_telepon ?? '-' }}</span>
                    </div>
                    <div class="pt-2 border-t border-slate-100">
                        <span class="text-slate-500 block mb-1">Alamat:</span>
                        <p class="text-slate-700 bg-slate-50 p-2.5 rounded-lg border border-slate-100">{{ $siswa->alamat ?? 'Belum ada data alamat.' }}</p>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 mt-4 text-center">
                <span class="text-[11px] text-slate-400">Total Kunjungan ke UKS: <strong class="text-rose-600 text-sm">{{ $siswa->kunjungans->count() }}x</strong></span>
            </div>
        </div>

        <!-- Visit History List -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
            <div>
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 text-base">Riwayat Kunjungan ke UKS</h3>
                        <p class="text-xs text-slate-500">Daftar pemeriksaan, keluhan, dan obat yang pernah diterima siswa ini</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 text-xs font-bold border border-rose-200">
                        {{ $siswa->kunjungans->count() }} Kunjungan
                    </span>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($siswa->kunjungans as $k)
                    <div class="p-4 sm:p-5 hover:bg-slate-50/80 transition space-y-2">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                <span class="font-bold text-slate-900 text-xs sm:text-sm">
                                    {{ $k->tanggal_kunjungan->translatedFormat('l, d F Y - H:i') }} WITA
                                </span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700">
                                    Status: {{ $k->status }}
                                </span>
                                <a href="{{ route('kunjungans.cetak-pdf', $k) }}" target="_blank" class="p-1 text-slate-400 hover:text-emerald-600" title="Cetak Surat Resep">
                                    <i class="fa-solid fa-print"></i>
                                </a>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs bg-slate-50 p-3 rounded-xl border border-slate-100">
                            <div>
                                <span class="font-bold text-slate-500 text-[10px] uppercase tracking-wider block">Keluhan Siswa:</span>
                                <p class="text-slate-800 font-medium mt-0.5">{{ $k->keluhan }}</p>
                                @if($k->diagnosa)
                                <p class="text-[11px] text-slate-500 mt-1">Diagnosa: <em class="text-slate-700">{{ $k->diagnosa }}</em></p>
                                @endif
                            </div>
                            <div>
                                <span class="font-bold text-slate-500 text-[10px] uppercase tracking-wider block">Obat Diberikan:</span>
                                <p class="text-rose-700 font-bold mt-0.5">
                                    <i class="fa-solid fa-pills mr-1"></i> {{ $k->obat->nama_obat ?? '-' }} ({{ $k->jumlah_obat }} {{ $k->obat->satuan ?? 'pcs' }})
                                </p>
                                @if($k->keterangan_dosis)
                                <p class="text-[11px] text-slate-500 mt-1">Dosis: {{ $k->keterangan_dosis }}</p>
                                @endif
                            </div>
                        </div>

                        @if($k->tindakan)
                        <p class="text-xs text-slate-600 pl-3 border-l-2 border-emerald-400">
                            <strong>Tindakan Pertolongan:</strong> {{ $k->tindakan }}
                        </p>
                        @endif

                        <div class="text-[10px] text-slate-400 text-right">
                            Pemeriksa: {{ $k->petugas->name ?? 'Petugas UKS' }}
                        </div>
                    </div>
                    @empty
                    <div class="py-12 text-center text-slate-400">
                        <i class="fa-solid fa-heart-pulse text-3xl mb-2 text-slate-300 block"></i>
                        <span>Siswa ini belum pernah tercatat berkunjung ke UKS.</span>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
