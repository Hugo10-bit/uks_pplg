@extends('layouts.app')

@section('title', 'Catat Kunjungan')
@section('page_title', 'Catat Kunjungan UKS')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Formulir Kunjungan Siswa</h2>
                <p class="text-xs text-slate-500 mt-0.5">Stok obat akan otomatis berkurang sesuai jumlah yang diberikan.</p>
            </div>
            <a href="{{ route('kunjungans.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                Kembali
            </a>
        </div>

        <form action="{{ route('kunjungans.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div>
                <label for="siswa_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Siswa yang Berkunjung <span class="text-rose-600">*</span></label>
                <select id="siswa_id" name="siswa_id" required
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 text-sm text-slate-900 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-500/15">
                    <option value="">Pilih siswa</option>
                    @foreach($siswas as $siswa)
                        <option value="{{ $siswa->id }}" {{ (string) old('siswa_id', $selectedSiswaId) === (string) $siswa->id ? 'selected' : '' }}>
                            {{ $siswa->nama }} — {{ $siswa->kelas }} ({{ $siswa->jurusan }})
                        </option>
                    @endforeach
                </select>
                @error('siswa_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="obat_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Obat yang Diberikan <span class="text-rose-600">*</span></label>
                    <select id="obat_id" name="obat_id" required
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 text-sm text-slate-900 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-500/15">
                        <option value="">Pilih obat</option>
                        @foreach($obats as $obat)
                            <option value="{{ $obat->id }}" {{ (string) old('obat_id', $selectedObatId) === (string) $obat->id ? 'selected' : '' }}>
                                {{ $obat->nama_obat }} (Stok: {{ $obat->jumlah_stok }} {{ $obat->satuan }})
                            </option>
                        @endforeach
                    </select>
                    @error('obat_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="jumlah_obat" class="block text-xs font-semibold text-slate-700 mb-1.5">Jumlah Obat <span class="text-rose-600">*</span></label>
                    <input type="number" id="jumlah_obat" name="jumlah_obat" value="{{ old('jumlah_obat', 1) }}" min="1" required
                           class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 text-sm text-slate-900 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-500/15">
                    @error('jumlah_obat') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="tanggal_kunjungan" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal & Waktu Kunjungan <span class="text-rose-600">*</span></label>
                <input type="datetime-local" id="tanggal_kunjungan" name="tanggal_kunjungan"
                       value="{{ old('tanggal_kunjungan', now()->format('Y-m-d\TH:i')) }}" required
                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 text-sm text-slate-900 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-500/15">
                @error('tanggal_kunjungan') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="keluhan" class="block text-xs font-semibold text-slate-700 mb-1.5">Keluhan Siswa <span class="text-rose-600">*</span></label>
                <textarea id="keluhan" name="keluhan" rows="3" required
                          placeholder="Tuliskan keluhan yang dirasakan siswa..."
                          class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 text-sm text-slate-900 focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-blue-500/15">{{ old('keluhan') }}</textarea>
                @error('keluhan') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <a href="{{ route('kunjungans.index') }}"
                   class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2 rounded-lg bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-xs font-semibold transition-colors">
                    Simpan Kunjungan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
