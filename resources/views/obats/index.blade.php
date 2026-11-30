@extends('layouts.app')

@section('title', 'Data Obat & P3K')
@section('page_title', 'Data Obat & P3K')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Daftar Obat & Perlengkapan P3K</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pantau persediaan stok, kategori, dan tanggal kadaluarsa obat UKS.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('obats.export-excel') }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors">
                <i class="fa-solid fa-file-excel text-emerald-600"></i>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('obats.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-xs font-semibold transition-colors">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Obat</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <form action="{{ route('obats.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           data-auto-search
                           placeholder="Cari nama obat, kategori, atau satuan..."
                           class="w-full pl-9 pr-8 py-2 rounded-lg border border-slate-200 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-[#005A8D] focus:ring-2 focus:ring-[#005A8D]/15">
                    @if(request('search'))
                    <a href="{{ route('obats.index', request()->except('search')) }}"
                       class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700"
                       title="Hapus pencarian">
                        <i class="fa-solid fa-xmark text-xs"></i>
                    </a>
                    @endif
                </div>
            </div>
            <div class="md:col-span-2">
                <select name="kategori" onchange="this.form.submit()"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-[#2563EB]">
                    <option value="">Semua Kategori</option>
                    @foreach($listKategori as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <select name="status_stok" onchange="this.form.submit()"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-[#2563EB]">
                    <option value="">Semua Stok</option>
                    <option value="tersedia" {{ request('status_stok') === 'tersedia' ? 'selected' : '' }}>Tersedia (&gt; 5)</option>
                    <option value="menipis" {{ request('status_stok') === 'menipis' ? 'selected' : '' }}>Menipis (1-5)</option>
                    <option value="habis" {{ request('status_stok') === 'habis' ? 'selected' : '' }}>Habis (0)</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <select name="filter_kadaluarsa" onchange="this.form.submit()"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-[#2563EB]">
                    <option value="">Semua Kadaluarsa</option>
                    <option value="hampir_expired" {{ request('filter_kadaluarsa') === 'hampir_expired' ? 'selected' : '' }}>Hampir Kadaluarsa</option>
                    <option value="expired" {{ request('filter_kadaluarsa') === 'expired' ? 'selected' : '' }}>Sudah Kadaluarsa</option>
                </select>
            </div>
            <div class="md:col-span-1 flex items-center justify-end">
                @if(request()->hasAny(['search', 'kategori', 'status_stok', 'filter_kadaluarsa']))
                <a href="{{ route('obats.index') }}"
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
                        <th class="py-3 px-4">Obat</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Jumlah Stok</th>
                        <th class="py-3 px-4">Satuan</th>
                        <th class="py-3 px-4">Kadaluarsa</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($obats as $index => $obat)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3 px-4 text-slate-500 tabular-nums">{{ $obats->firstItem() + $index }}</td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $obat->gambar_url }}" alt="{{ $obat->nama_obat }}"
                                     loading="lazy" decoding="async"
                                     class="w-9 h-9 rounded-lg object-cover border border-slate-200 bg-slate-50 shrink-0">
                                <span class="font-semibold text-slate-900">{{ $obat->nama_obat }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4 text-slate-700">{{ $obat->kategori }}</td>
                        <td class="py-3 px-4 font-bold text-slate-900 tabular-nums">{{ $obat->jumlah_stok }}</td>
                        <td class="py-3 px-4 text-slate-600">{{ $obat->satuan }}</td>
                        <td class="py-3 px-4 tabular-nums {{ $obat->is_expired ? 'text-rose-600 font-semibold' : 'text-slate-600' }}">
                            {{ $obat->tanggal_kadaluarsa ? $obat->tanggal_kadaluarsa->format('d/m/Y') : '-' }}
                        </td>
                        <td class="py-3 px-4">
                            @if($obat->status_stok === 'Habis')
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 text-[11px] font-semibold">Habis</span>
                            @elseif($obat->status_stok === 'Menipis')
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 text-[11px] font-semibold">Menipis</span>
                            @else
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[11px] font-semibold">Tersedia</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('obats.show', $obat) }}"
                                   class="p-1.5 rounded-lg text-slate-500 hover:text-[#2563EB] hover:bg-blue-50 transition-colors"
                                   title="Detail">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </a>
                                <a href="{{ route('obats.edit', $obat) }}"
                                   class="p-1.5 rounded-lg text-slate-500 hover:text-amber-600 hover:bg-amber-50 transition-colors"
                                   title="Ubah">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </a>
                                <form action="{{ route('obats.destroy', $obat) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus obat {{ $obat->nama_obat }}?')">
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
                        <td colspan="8" class="py-12 text-center">
                            <div class="inline-flex flex-col items-center gap-2">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center">
                                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                                </div>
                                @if(request()->anyFilled(['search', 'kategori', 'status_stok', 'filter_kadaluarsa']))
                                    <p class="text-sm font-semibold text-slate-700">Data tidak ditemukan</p>
                                    <p class="text-xs text-slate-500">
                                        @if(request('search'))
                                            Data obat untuk pencarian <strong>"{{ request('search') }}"</strong> tidak ada.
                                        @else
                                            Data obat dengan filter yang dipilih tidak ada.
                                        @endif
                                    </p>
                                    <a href="{{ route('obats.index') }}" class="mt-1 px-3.5 py-1.5 rounded-lg bg-[#005A8D] hover:bg-[#004670] text-white text-xs font-semibold transition-colors">
                                        Reset Pencarian
                                    </a>
                                @else
                                    <p class="text-sm font-semibold text-slate-700">Belum ada data obat</p>
                                    <p class="text-xs text-slate-500">Tambahkan data obat & P3K terlebih dahulu.</p>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($obats->hasPages())
        <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/50">
            {{ $obats->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
