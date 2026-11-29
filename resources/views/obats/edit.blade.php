@extends('layouts.app')

@section('title', 'Ubah Obat - ' . $obat->nama_obat)
@section('page_title', 'Ubah Data Obat')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Card Form -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-sm" x-data="{
        imagePreview: '{{ $obat->gambar_url }}',
        previewFile(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => { this.imagePreview = e.target.result; };
                reader.readAsDataURL(file);
            }
        }
    }">
        <div class="border-b border-slate-100 pb-4 mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Perbarui Obat: {{ $obat->nama_obat }}</h2>
                <p class="text-xs text-slate-500">Edit stok, tanggal kadaluarsa, atau ganti foto obat</p>
            </div>
            <a href="{{ route('obats.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="{{ route('obats.update', $obat) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Baris 1: Kode Obat & Nama Obat -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label for="kode_obat" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kode Obat <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="kode_obat" name="kode_obat" value="{{ old('kode_obat', $obat->kode_obat) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('kode_obat') ? 'border-rose-500 bg-rose-50/20' : 'border-slate-300' }} text-sm font-mono focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    @error('kode_obat')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="nama_obat" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Obat / Alat Medis <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="nama_obat" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('nama_obat') ? 'border-rose-500 bg-rose-50/20' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    @error('nama_obat')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Baris 2: Jenis Obat, Stok, Satuan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label for="jenis_obat" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Bentuk / Jenis Obat <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="jenis_obat" name="jenis_obat" value="{{ old('jenis_obat', $obat->jenis_obat) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('jenis_obat') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none">
                </div>

                <div>
                    <label for="stok" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Jumlah Stok Tersedia <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" id="stok" name="stok" value="{{ old('stok', $obat->stok) }}" min="0" required
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('stok') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none">
                </div>

                <div>
                    <label for="satuan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Satuan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="satuan" name="satuan" value="{{ old('satuan', $obat->satuan) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('satuan') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none">
                </div>
            </div>

            <!-- Baris 3: Tanggal Kadaluarsa & Indikasi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="tanggal_kadaluarsa" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Tanggal Kadaluarsa (Expired Date)
                    </label>
                    <input type="date" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" 
                           value="{{ old('tanggal_kadaluarsa', $obat->tanggal_kadaluarsa ? $obat->tanggal_kadaluarsa->format('Y-m-d') : '') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none">
                </div>

                <div>
                    <label for="indikasi" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Indikasi / Khasiat & Kegunaan
                    </label>
                    <input type="text" id="indikasi" name="indikasi" value="{{ old('indikasi', $obat->indikasi) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none">
                </div>
            </div>

            <!-- Baris 4: Deskripsi & Upload Gambar (Fitur Bonus +10) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="deskripsi" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Deskripsi & Aturan Pakai
                    </label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"
                              class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none">{{ old('deskripsi', $obat->deskripsi) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Ganti Foto Kemasan / Gambar Obat
                    </label>
                    <div class="flex items-center gap-4">
                        <div class="w-20 h-20 rounded-xl border-2 border-slate-200 bg-slate-50 flex items-center justify-center overflow-hidden shrink-0 shadow-sm">
                            <img :src="imagePreview" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1">
                            <input type="file" name="gambar" id="gambar" accept="image/*" @change="previewFile($event)"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100 cursor-pointer">
                            <p class="text-[11px] text-slate-400 mt-1">Pilih gambar baru jika ingin mengganti gambar saat ini.</p>
                            @error('gambar')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('obats.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-xs transition">
                    Batalkan
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-md shadow-amber-600/30 transition flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
