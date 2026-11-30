@extends('layouts.app')

@section('title', 'Tambah Obat')
@section('page_title', 'Tambah Data Obat & P3K')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Formulir Data Obat</h2>
                <p class="text-xs text-slate-500 mt-0.5">Tambahkan obat atau perlengkapan P3K ke inventaris UKS.</p>
            </div>
            <a href="{{ route('obats.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                Kembali
            </a>
        </div>

        <form action="{{ route('obats.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nama_obat" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Obat / Perlengkapan <span class="text-rose-600">*</span></label>
                    <input type="text" id="nama_obat" name="nama_obat" value="{{ old('nama_obat') }}" required
                           placeholder="Contoh: Paracetamol"
                           class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 text-sm text-slate-900 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-500/15">
                    @error('nama_obat') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="kategori" class="block text-xs font-semibold text-slate-700 mb-1.5">Kategori <span class="text-rose-600">*</span></label>
                    <input type="text" id="kategori" name="kategori" value="{{ old('kategori') }}" required
                           placeholder="Contoh: Obat Demam"
                           class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 text-sm text-slate-900 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-500/15">
                    @error('kategori') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="jumlah_stok" class="block text-xs font-semibold text-slate-700 mb-1.5">Jumlah Stok <span class="text-rose-600">*</span></label>
                    <input type="number" id="jumlah_stok" name="jumlah_stok" value="{{ old('jumlah_stok', 0) }}" min="0" required
                           class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 text-sm text-slate-900 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-500/15">
                    @error('jumlah_stok') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="satuan" class="block text-xs font-semibold text-slate-700 mb-1.5">Satuan <span class="text-rose-600">*</span></label>
                    <input type="text" id="satuan" name="satuan" value="{{ old('satuan', 'tablet') }}" required
                           placeholder="tablet, pcs, botol"
                           class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 text-sm text-slate-900 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-500/15">
                    @error('satuan') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tanggal_kadaluarsa" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Kadaluarsa</label>
                    <input type="date" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa') }}"
                           class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 text-sm text-slate-900 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-500/15">
                    @error('tanggal_kadaluarsa') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="gambar" class="block text-xs font-semibold text-slate-700 mb-1.5">Foto Obat (Opsional, maks. 2 MB)</label>
                <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                       class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-slate-100 file:text-slate-700 file:font-semibold hover:file:bg-slate-200">
                @error('gambar') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <a href="{{ route('obats.index') }}"
                   class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2 rounded-lg bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-xs font-semibold transition-colors">
                    Simpan Obat
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
