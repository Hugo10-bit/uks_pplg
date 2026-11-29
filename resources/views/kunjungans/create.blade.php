@extends('layouts.app')

@section('title', 'Catat Kunjungan Baru')
@section('page_title', 'Catat Transaksi Kunjungan Siswa')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Card Form -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-sm" x-data="{
        selectedSiswaId: '{{ old('siswa_id', $selectedSiswaId) }}',
        selectedObatId: '{{ old('obat_id', $selectedObatId) }}',
        siswasData: @json($siswas->keyBy('id')),
        obatsData: @json($obats->keyBy('id')),

        get currentSiswa() {
            return this.siswasData[this.selectedSiswaId] || null;
        },
        get currentObat() {
            return this.obatsData[this.selectedObatId] || null;
        }
    }">
        <div class="border-b border-slate-100 pb-4 mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Formulir Rekam Medis & Pemberian Obat</h2>
                <p class="text-xs text-slate-500">Mencatat keluhan, diagnosis, tindakan, dan obat yang diserahkan kepada siswa</p>
            </div>
            <a href="{{ route('kunjungans.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="{{ route('kunjungans.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- 1. Siapa siswa yang berkunjung -->
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-3">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-rose-600 text-white font-bold text-xs flex items-center justify-center">1</span>
                    <label for="siswa_id" class="text-xs font-bold text-slate-800 uppercase tracking-wider">
                        Pilih Siswa yang Berkunjung <span class="text-rose-500">*</span>
                    </label>
                </div>

                <select id="siswa_id" name="siswa_id" x-model="selectedSiswaId" required
                        class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('siswa_id') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none bg-white">
                    <option value="">-- Cari / Pilih Siswa Berdasarkan Nama & NIS --</option>
                    @foreach($siswas as $s)
                        <option value="{{ $s->id }}" {{ (old('siswa_id', $selectedSiswaId) == $s->id) ? 'selected' : '' }}>
                            {{ $s->nama }} — {{ $s->kelas }} (NIS: {{ $s->nis }})
                        </option>
                    @endforeach
                </select>
                @error('siswa_id')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror

                <!-- Dynamic Student Medical Alert & Info -->
                <template x-if="currentSiswa">
                    <div class="p-3 bg-white rounded-lg border border-slate-200 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-2 animate-fade-in">
                        <div>
                            <span class="font-bold text-slate-900" x-text="currentSiswa.nama"></span>
                            <span class="text-slate-500 ml-2" x-text="'(' + currentSiswa.kelas + ' - ' + currentSiswa.jurusan + ')'"></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded bg-rose-100 text-rose-800 font-bold" x-text="'Goldar: ' + (currentSiswa.golongan_darah || '-')"></span>
                            <template x-if="currentSiswa.alergi && currentSiswa.alergi.toLowerCase() !== 'tidak ada'">
                                <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-bold flex items-center gap-1">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                    <span x-text="'Alergi: ' + currentSiswa.alergi"></span>
                                </span>
                            </template>
                        </div>
                    </div>
                </template>
            </div>

            <!-- 2. Kapan siswa berkunjung & Status -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="tanggal_kunjungan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Waktu & Tanggal Kunjungan <span class="text-rose-500">*</span>
                    </label>
                    <input type="datetime-local" id="tanggal_kunjungan" name="tanggal_kunjungan" 
                           value="{{ old('tanggal_kunjungan', now()->format('Y-m-d\TH:i')) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('tanggal_kunjungan') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    @error('tanggal_kunjungan')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Status Tindak Lanjut Siswa <span class="text-rose-500">*</span>
                    </label>
                    <select id="status" name="status" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none bg-white">
                        <option value="Kembali ke Kelas" {{ old('status') === 'Kembali ke Kelas' ? 'selected' : '' }}>Kembali ke Kelas (Pulih)</option>
                        <option value="Istirahat di UKS" {{ old('status') === 'Istirahat di UKS' ? 'selected' : '' }}>Istirahat di Ruang UKS</option>
                        <option value="Dirujuk" {{ old('status') === 'Dirujuk' ? 'selected' : '' }}>Dirujuk (ke Puskesmas / Rumah Sakit)</option>
                        <option value="Pulang" {{ old('status') === 'Pulang' ? 'selected' : '' }}>Diizinkan Pulang ke Rumah</option>
                    </select>
                </div>
            </div>

            <!-- 3. Keluhan apa yang dialami & Diagnosa -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="keluhan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Keluhan yang Dialami Siswa <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="keluhan" name="keluhan" rows="3" required
                              class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('keluhan') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                              placeholder="Deskripsikan keluhan siswa, misal: Pusing, mual, sakit maag kambuh, demam, luka lecet...">{{ old('keluhan') }}</textarea>
                    @error('keluhan')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="diagnosa" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Diagnosa Medis / Hasil Pemeriksaan Sementara
                    </label>
                    <textarea id="diagnosa" name="diagnosa" rows="3"
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                              placeholder="Misal: Cephalgia (Sakit Kepala), Gastritis Akut, Vulnus Excoriatum (Luka Lecet)...">{{ old('diagnosa') }}</textarea>
                </div>
            </div>

            <!-- 4. Obat apa yang diberikan & Dosis -->
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-4">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-rose-600 text-white font-bold text-xs flex items-center justify-center">2</span>
                    <label class="text-xs font-bold text-slate-800 uppercase tracking-wider">
                        Obat & Tindakan Pertolongan Pertama <span class="text-rose-500">*</span>
                    </label>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label for="obat_id" class="block text-xs font-semibold text-slate-700 mb-1">
                            Pilih Obat yang Diberikan <span class="text-rose-500">*</span>
                        </label>
                        <select id="obat_id" name="obat_id" x-model="selectedObatId" required
                                class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('obat_id') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none bg-white">
                            <option value="">-- Pilih Obat --</option>
                            @foreach($obats as $o)
                                <option value="{{ $o->id }}" {{ (old('obat_id', $selectedObatId) == $o->id) ? 'selected' : '' }}>
                                    {{ $o->nama_obat }} (Tersedia: {{ $o->stok }} {{ $o->satuan }}) - {{ $o->jenis_obat }}
                                </option>
                            @endforeach
                        </select>
                        @error('obat_id')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror

                        <!-- Dynamic Medicine Stock Info -->
                        <template x-if="currentObat">
                            <div class="mt-2 text-xs flex items-center gap-2 text-slate-600">
                                <span>Stok Tersedia: <strong class="text-emerald-700" x-text="currentObat.stok + ' ' + currentObat.satuan"></strong></span>
                                <span>•</span>
                                <span class="italic" x-text="'Khasiat: ' + (currentObat.indikasi || '-')"></span>
                            </div>
                        </template>
                    </div>

                    <div>
                        <label for="jumlah_obat" class="block text-xs font-semibold text-slate-700 mb-1">
                            Jumlah Diberikan <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" id="jumlah_obat" name="jumlah_obat" value="{{ old('jumlah_obat', 1) }}" min="1" required
                               class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('jumlah_obat') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none">
                        @error('jumlah_obat')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="keterangan_dosis" class="block text-xs font-semibold text-slate-700 mb-1">
                            Aturan Pakai / Keterangan Dosis
                        </label>
                        <input type="text" id="keterangan_dosis" name="keterangan_dosis" value="{{ old('keterangan_dosis', '1 tablet sesudah makan') }}"
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                               placeholder="Contoh: 1 tablet sesudah makan, dioleskan pada luka...">
                    </div>

                    <div>
                        <label for="tindakan" class="block text-xs font-semibold text-slate-700 mb-1">
                            Tindakan / Pertolongan Pertama
                        </label>
                        <input type="text" id="tindakan" name="tindakan" value="{{ old('tindakan') }}"
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                               placeholder="Contoh: Istirahat 30 menit, kompres air hangat...">
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('kunjungans.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-xs transition">
                    Batalkan
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-md shadow-rose-600/30 transition flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan & Kurangi Stok Obat</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
