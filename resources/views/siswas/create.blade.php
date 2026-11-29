@extends('layouts.app')

@section('title', 'Tambah Siswa')
@section('page_title', 'Tambah Data Siswa Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Card Form -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="border-b border-slate-100 pb-4 mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Formulir Pendaftaran Siswa UKS</h2>
                <p class="text-xs text-slate-500">Lengkapi biodata siswa untuk keperluan pencatatan riwayat kesehatan</p>
            </div>
            <a href="{{ route('siswas.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="{{ route('siswas.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Baris 1: NIS & Nama -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="nis" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nomor Induk Siswa (NIS) <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="nis" name="nis" value="{{ old('nis') }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('nis') ? 'border-rose-500 bg-rose-50/20' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                           placeholder="Contoh: 20261010">
                    @error('nis')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Lengkap Siswa <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('nama') ? 'border-rose-500 bg-rose-50/20' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                           placeholder="Masukkan nama lengkap siswa">
                    @error('nama')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Baris 2: Jenis Kelamin, Kelas, Jurusan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label for="jenis_kelamin" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Jenis Kelamin <span class="text-rose-500">*</span>
                    </label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required
                            class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('jenis_kelamin') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none bg-white">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kelas" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Tingkat & Rombel (Kelas) <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="kelas" name="kelas" value="{{ old('kelas') }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('kelas') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                           placeholder="Contoh: X PPLG 1 / XI TJKT 2">
                    @error('kelas')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jurusan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kompetensi Keahlian (Jurusan) <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="jurusan" name="jurusan" value="{{ old('jurusan') }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('jurusan') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                           placeholder="Contoh: PPLG / TJKT / DKV / Animasi">
                    @error('jurusan')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Baris 3: Tanggal Lahir, Golongan Darah, No. HP -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label for="tanggal_lahir" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Tanggal Lahir
                    </label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    @error('tanggal_lahir')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="golongan_darah" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Golongan Darah
                    </label>
                    <select id="golongan_darah" name="golongan_darah"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none bg-white">
                        <option value="">-- Pilih Gol. Darah --</option>
                        <option value="A" {{ old('golongan_darah') === 'A' ? 'selected' : '' }}>A</option>
                        <option value="B" {{ old('golongan_darah') === 'B' ? 'selected' : '' }}>B</option>
                        <option value="AB" {{ old('golongan_darah') === 'AB' ? 'selected' : '' }}>AB</option>
                        <option value="O" {{ old('golongan_darah') === 'O' ? 'selected' : '' }}>O</option>
                    </select>
                </div>

                <div>
                    <label for="no_telepon" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        No. HP / Kontak Wali
                    </label>
                    <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                           placeholder="Contoh: 081234567890">
                </div>
            </div>

            <!-- Baris 4: Catatan Alergi & Alamat -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="alergi" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Riwayat Alergi (Obat / Makanan / Lingkungan)
                    </label>
                    <input type="text" id="alergi" name="alergi" value="{{ old('alergi', 'Tidak Ada') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                           placeholder="Contoh: Alergi Paracetamol, Asma dingin">
                    <p class="text-[11px] text-slate-400 mt-1">Catatan ini akan diperhatikan saat pemberian obat.</p>
                </div>

                <div>
                    <label for="alamat" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Alamat Tempat Tinggal
                    </label>
                    <textarea id="alamat" name="alamat" rows="2"
                              class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                              placeholder="Alamat lengkap domisili siswa...">{{ old('alamat') }}</textarea>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('siswas.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-xs transition">
                    Batalkan
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-md shadow-rose-600/30 transition flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Data Siswa</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
