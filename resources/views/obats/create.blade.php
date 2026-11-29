@extends('layouts.app')

@section('title', 'Tambah Obat & P3K')
@section('page_title', 'Tambah Obat / Item P3K Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Card Form -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-sm" x-data="{
        imagePreview: null,
        fileError: '',
        fileInfo: '',
        previewFile(event) {
            this.fileError = '';
            this.fileInfo = '';
            const file = event.target.files[0];
            if (!file) {
                this.imagePreview = null;
                return;
            }
            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            const maxSize = 2 * 1024 * 1024; // 2 MB
            if (!allowedTypes.includes(file.type)) {
                this.fileError = 'Hanya boleh mengunggah file foto (JPG, JPEG, PNG, WEBP). File dokumen tidak diperbolehkan.';
                this.imagePreview = null;
                event.target.value = '';
                window.dispatchEvent(new CustomEvent('notify', {
                    detail: { type: 'error', title: 'Format File Ditolak', message: this.fileError }
                }));
                return;
            }
            if (file.size > maxSize) {
                const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                this.fileError = `Ukuran foto terlalu besar (${sizeMb} MB). Maksimal ukuran foto adalah 2 MB.`;
                this.imagePreview = null;
                event.target.value = '';
                window.dispatchEvent(new CustomEvent('notify', {
                    detail: { type: 'error', title: 'Ukuran Foto Melebihi Batas', message: this.fileError }
                }));
                return;
            }
            this.fileInfo = `${file.name} (${(file.size / (1024 * 1024)).toFixed(2)} MB)`;
            const reader = new FileReader();
            reader.onload = (e) => { this.imagePreview = e.target.result; };
            reader.readAsDataURL(file);
        }
    }">
        <div class="border-b border-slate-100 pb-4 mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Formulir Tambah Obat UKS</h2>
                <p class="text-xs text-slate-500">Tambahkan stok obat atau perlengkapan pertolongan pertama (P3K)</p>
            </div>
            <a href="{{ route('obats.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="{{ route('obats.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Baris 1: Kode Obat & Nama Obat -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label for="kode_obat" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kode Obat <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="kode_obat" name="kode_obat" value="{{ old('kode_obat', $suggestedKode) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('kode_obat') ? 'border-rose-500 bg-rose-50/20' : 'border-slate-300' }} text-sm font-mono focus:ring-2 focus:ring-rose-500 focus:outline-none"
                           placeholder="OBT-001">
                    @error('kode_obat')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="nama_obat" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Obat / Alat Medis <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="nama_obat" name="nama_obat" value="{{ old('nama_obat') }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('nama_obat') ? 'border-rose-500 bg-rose-50/20' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                           placeholder="Contoh: Paracetamol 500mg / Betadine 30ml">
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
                    <input type="text" id="jenis_obat" name="jenis_obat" value="{{ old('jenis_obat') }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('jenis_obat') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                           placeholder="Tablet / Sirup / Kapsul / Salep / P3K">
                    @error('jenis_obat')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stok" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Jumlah Stok Awal <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" id="stok" name="stok" value="{{ old('stok', 10) }}" min="0" required
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('stok') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    @error('stok')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="satuan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Satuan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="satuan" name="satuan" value="{{ old('satuan', 'Tablet') }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('satuan') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                           placeholder="Tablet / Botol / Strip / Pcs / Tube">
                    @error('satuan')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Baris 3: Tanggal Kadaluarsa & Indikasi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="tanggal_kadaluarsa" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Tanggal Kadaluarsa (Expired Date)
                    </label>
                    <input type="date" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    <p class="text-[11px] text-slate-400 mt-1">Sistem akan otomatis memberi peringatan jika mendekati tanggal ini.</p>
                </div>

                <div>
                    <label for="indikasi" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Indikasi
                    </label>
                    <input type="text" id="indikasi" name="indikasi" value="{{ old('indikasi') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                           placeholder="Contoh: Meredakan demam, sakit kepala, pusing">
                </div>
            </div>

            <!-- Baris 4: Deskripsi & Upload Foto -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="deskripsi" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Deskripsi & Aturan Pakai
                    </label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"
                              class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                              placeholder="Keterangan dosis, efek samping, atau catatan penyimpanan...">{{ old('deskripsi') }}</textarea>
                </div>

                <div>
                    <label for="gambar" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Upload Foto Obat
                    </label>
                    <div class="flex items-center gap-4">
                        <div class="w-20 h-20 rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 flex items-center justify-center overflow-hidden shrink-0">
                            <template x-if="imagePreview">
                                <img :src="imagePreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!imagePreview">
                                <i class="fa-solid fa-image text-slate-400 text-2xl"></i>
                            </template>
                        </div>
                        <div class="flex-1">
                            <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" @change="previewFile($event)"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-[#3B63F6] hover:file:bg-blue-100 cursor-pointer">
                            <p class="text-[11px] text-slate-500 mt-1.5 flex items-center gap-1">
                                <i class="fa-solid fa-circle-info text-blue-500"></i>
                                <span>Hanya file foto (<strong>JPG, JPEG, PNG, WEBP</strong>) &bull; Maksimal <strong>2 MB</strong>.</span>
                            </p>
                            <template x-if="fileInfo">
                                <p class="text-[11px] text-emerald-600 font-semibold mt-1" x-text="'Foto siap diunggah: ' + fileInfo"></p>
                            </template>
                            <template x-if="fileError">
                                <p class="text-xs text-rose-600 font-semibold mt-1" x-text="fileError"></p>
                            </template>
                            @error('gambar')
                                <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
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
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-md shadow-rose-600/30 transition flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Data Obat</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
