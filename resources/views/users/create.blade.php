@extends('layouts.app')

@section('title', 'Tambah Pengguna')
@section('page_title', 'Tambah Pengguna Sistem')

@section('content')
<div class="max-w-xl mx-auto space-y-6">

    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="border-b border-slate-100 pb-4 mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Form Pengguna Baru</h2>
                <p class="text-xs text-slate-500">Daftarkan akun admin atau petugas UKS baru</p>
            </div>
            <a href="{{ route('users.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="{{ route('users.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                       placeholder="Contoh: Ns. Siti Rahmah, S.Kep">
                @error('name')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Alamat Email (Untuk Login) <span class="text-rose-500">*</span>
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                       placeholder="nama@uks.sch.id">
                @error('email')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="role" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Role Hak Akses <span class="text-rose-500">*</span>
                </label>
                <select id="role" name="role" required
                        class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('role') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none bg-white">
                    <option value="petugas" {{ old('role') === 'petugas' ? 'selected' : '' }}>Petugas UKS (Pelayanan & Catat Kunjungan)</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator (Akses Penuh Seluruh Sistem)</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kata Sandi <span class="text-rose-500">*</span>
                    </label>
                    <input type="password" id="password" name="password" minlength="8" required
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('password') ? 'border-rose-500' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                           placeholder="Minimal 8 karakter">
                    @error('password')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Konfirmasi Sandi <span class="text-rose-500">*</span>
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                           placeholder="Ulangi kata sandi">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('users.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-xs transition">
                    Batalkan
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-md shadow-rose-600/30 transition flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Pengguna</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
