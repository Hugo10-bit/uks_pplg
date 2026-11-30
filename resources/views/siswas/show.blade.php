@extends('layouts.app')

@section('title', 'Detail Siswa')
@section('page_title', 'Detail Siswa')

@section('content')
<div class="space-y-5">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
            <div>
                <h2 class="text-xl font-bold text-slate-900">{{ $siswa->nama }}</h2>
                <p class="text-xs text-slate-500 mt-1">{{ $siswa->kelas }} &bull; {{ $siswa->jurusan }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('kunjungans.create', ['siswa_id' => $siswa->id]) }}"
                   class="px-3.5 py-2 rounded-lg bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-xs font-semibold">
                    Catat Kunjungan
                </a>
                <a href="{{ route('siswas.edit', $siswa) }}"
                   class="px-3.5 py-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold">
                    Edit
                </a>
                <a href="{{ route('siswas.index') }}"
                   class="px-3.5 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold">
                    Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 pt-5 text-xs">
            <div>
                <p class="text-slate-500">Kelas</p>
                <p class="font-semibold text-slate-900 mt-1">{{ $siswa->kelas }}</p>
            </div>
            <div>
                <p class="text-slate-500">Jurusan</p>
                <p class="font-semibold text-slate-900 mt-1">{{ $siswa->jurusan }}</p>
            </div>
            <div>
                <p class="text-slate-500">Jenis Kelamin</p>
                <p class="font-semibold text-slate-900 mt-1">{{ $siswa->jenis_kelamin }}</p>
            </div>
            <div>
                <p class="text-slate-500">No. HP</p>
                <p class="font-mono font-semibold text-slate-900 mt-1">{{ $siswa->no_hp ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Riwayat Kunjungan UKS</h3>
            <span class="text-xs font-semibold text-slate-500">{{ $siswa->kunjungans->count() }} kunjungan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/60 border-b border-slate-200 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4">Tanggal Kunjungan</th>
                        <th class="py-3 px-4">Keluhan</th>
                        <th class="py-3 px-4">Obat Diberikan</th>
                        <th class="py-3 px-4">Jumlah Obat</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($siswa->kunjungans as $k)
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3 px-4 text-slate-700 tabular-nums">{{ $k->tanggal_kunjungan->format('d/m/Y H:i') }}</td>
                        <td class="py-3 px-4 text-slate-800">{{ $k->keluhan }}</td>
                        <td class="py-3 px-4 font-semibold text-slate-900">{{ $k->obat->nama_obat ?? '-' }}</td>
                        <td class="py-3 px-4 text-slate-700 tabular-nums">{{ $k->jumlah_obat }} {{ $k->obat->satuan ?? '' }}</td>
                        <td class="py-3 px-4 text-right">
                            <a href="{{ route('kunjungans.show', $k) }}" class="text-[#2563EB] font-semibold hover:underline">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-xs text-slate-400">
                            Siswa ini belum memiliki riwayat kunjungan UKS.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
