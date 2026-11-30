@extends('layouts.app')

@section('title', 'Data Kunjungan')
@section('page_title', 'Data Kunjungan UKS')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Riwayat Kunjungan & Pemberian Obat</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pencatatan kunjungan siswa dan pengurangan stok obat otomatis.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('kunjungans.export-excel', request()->only(['start_date', 'end_date'])) }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors">
                <i class="fa-solid fa-file-excel text-emerald-600"></i>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('kunjungans.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-xs font-semibold transition-colors">
                <i class="fa-solid fa-plus"></i>
                <span>Catat Kunjungan</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <form action="{{ route('kunjungans.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-3">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           data-auto-search
                           placeholder="Cari siswa, keluhan, obat..."
                           class="w-full pl-9 pr-8 py-2 rounded-lg border border-slate-200 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-[#005A8D] focus:ring-2 focus:ring-[#005A8D]/15">
                    @if(request('search'))
                    <a href="{{ route('kunjungans.index', request()->except('search')) }}"
                       class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700"
                       title="Hapus pencarian">
                        <i class="fa-solid fa-xmark text-xs"></i>
                    </a>
                    @endif
                </div>
            </div>
            <div class="md:col-span-2">
                <select name="siswa_id" onchange="this.form.submit()"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-[#2563EB]">
                    <option value="">Semua Siswa</option>
                    @foreach($listSiswa as $s)
                        <option value="{{ $s->id }}" {{ (string) request('siswa_id') === (string) $s->id ? 'selected' : '' }}>
                            {{ $s->nama }} ({{ $s->kelas }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <select name="obat_id" onchange="this.form.submit()"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-[#2563EB]">
                    <option value="">Semua Obat</option>
                    @foreach($listObat as $o)
                        <option value="{{ $o->id }}" {{ (string) request('obat_id') === (string) $o->id ? 'selected' : '' }}>
                            {{ $o->nama_obat }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-4">
                <div class="flex items-center rounded-lg border border-slate-200 bg-white focus-within:border-[#005A8D] focus-within:ring-2 focus-within:ring-[#005A8D]/15 overflow-hidden">
                    <input type="date" name="start_date" value="{{ request('start_date') }}" onchange="this.form.submit()"
                           aria-label="Tanggal Mulai"
                           class="w-full px-2.5 py-2 text-xs text-slate-700 bg-transparent focus:outline-none">
                    <span class="px-1.5 text-[11px] font-medium text-slate-400 select-none shrink-0">s/d</span>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" onchange="this.form.submit()"
                           aria-label="Tanggal Akhir"
                           class="w-full px-2.5 py-2 text-xs text-slate-700 bg-transparent focus:outline-none">
                </div>
            </div>
            <div class="md:col-span-1 flex items-center justify-end">
                @if(request()->hasAny(['search', 'siswa_id', 'obat_id', 'start_date', 'end_date']))
                <a href="{{ route('kunjungans.index') }}"
                   class="w-full text-center px-3 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Tanggal Kunjungan</th>
                        <th class="py-3 px-4">Siswa</th>
                        <th class="py-3 px-4">Keluhan</th>
                        <th class="py-3 px-4">Obat Diberikan</th>
                        <th class="py-3 px-4">Jumlah</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($kunjungans as $index => $k)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3 px-4 text-slate-500 tabular-nums">{{ $kunjungans->firstItem() + $index }}</td>
                        <td class="py-3 px-4 text-slate-700 tabular-nums whitespace-nowrap">{{ $k->tanggal_kunjungan->format('d/m/Y H:i') }}</td>
                        <td class="py-3 px-4">
                            <p class="font-semibold text-slate-900">{{ $k->siswa->nama ?? '-' }}</p>
                            <p class="text-[11px] text-slate-500">{{ $k->siswa->kelas ?? '' }} &bull; {{ $k->siswa->jurusan ?? '' }}</p>
                        </td>
                        <td class="py-3 px-4 text-slate-700 max-w-xs">{{ $k->keluhan }}</td>
                        <td class="py-3 px-4 font-semibold text-slate-900">{{ $k->obat->nama_obat ?? '-' }}</td>
                        <td class="py-3 px-4 text-slate-700 tabular-nums whitespace-nowrap">{{ $k->jumlah_obat }} {{ $k->obat->satuan ?? '' }}</td>
                        <td class="py-3 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('kunjungans.cetak-pdf', $k) }}" target="_blank"
                                   class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition-colors"
                                   title="Cetak PDF">
                                    <i class="fa-solid fa-file-pdf text-xs"></i>
                                </a>
                                <a href="{{ route('kunjungans.show', $k) }}"
                                   class="p-1.5 rounded-lg text-slate-500 hover:text-[#2563EB] hover:bg-blue-50 transition-colors"
                                   title="Detail">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </a>
                                <a href="{{ route('kunjungans.edit', $k) }}"
                                   class="p-1.5 rounded-lg text-slate-500 hover:text-amber-600 hover:bg-amber-50 transition-colors"
                                   title="Ubah">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </a>
                                <form action="{{ route('kunjungans.destroy', $k) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus kunjungan ini? Stok obat akan dikembalikan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition-colors"
                                            title="Hapus">
                                        <i class="fa-solid fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center">
                            <div class="inline-flex flex-col items-center gap-2">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center">
                                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                                </div>
                                @if(request()->anyFilled(['search', 'siswa_id', 'obat_id', 'start_date', 'end_date']))
                                    <p class="text-sm font-semibold text-slate-700">Data tidak ditemukan</p>
                                    <p class="text-xs text-slate-500">
                                        @if(request('search'))
                                            Data kunjungan untuk pencarian <strong>"{{ request('search') }}"</strong> tidak ada.
                                        @else
                                            Data kunjungan dengan filter yang dipilih tidak ada.
                                        @endif
                                    </p>
                                    <a href="{{ route('kunjungans.index') }}" class="mt-1 px-3.5 py-1.5 rounded-lg bg-[#005A8D] hover:bg-[#004670] text-white text-xs font-semibold transition-colors">
                                        Reset Pencarian
                                    </a>
                                @else
                                    <p class="text-sm font-semibold text-slate-700">Belum ada data kunjungan</p>
                                    <p class="text-xs text-slate-500">Catat kunjungan siswa terlebih dahulu.</p>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($kunjungans->hasPages())
        <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/50">
            {{ $kunjungans->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
