@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Kelola Pengguna Sistem (Admin & Petugas)')

@section('content')
<div class="space-y-6">

    <!-- Header & Action -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Daftar Akun Pengguna UKS</h2>
                <p class="text-xs text-slate-500">Kelola hak akses role Administrator dan Petugas Pelayanan UKS</p>
            </div>
            <a href="{{ route('users.create') }}" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs transition flex items-center gap-2 shadow-sm shadow-rose-600/30 w-max">
                <i class="fa-solid fa-user-plus"></i>
                <span>Tambah Pengguna Baru</span>
            </a>
        </div>

        <!-- Search & Filter Role -->
        <form method="GET" action="{{ route('users.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-slate-100">
            <div class="sm:col-span-2">
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Cari Nama / Email Pengguna</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama atau email..."
                           data-auto-search
                           class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Filter Role Akses</label>
                <select name="role" onchange="this.form.submit()" class="w-full py-1.5 px-2.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    <option value="petugas" {{ request('role') === 'petugas' ? 'selected' : '' }}>Petugas UKS</option>
                </select>
            </div>
        </form>

        @if(request()->anyFilled(['search', 'role']))
        <div class="flex flex-wrap items-center justify-between gap-2 px-3.5 py-2 rounded-xl bg-blue-50/80 border border-blue-100 text-xs text-blue-900">
            <div class="flex flex-wrap items-center gap-1.5">
                <i class="fa-solid fa-circle-check text-[#3B63F6]"></i>
                <span class="font-semibold">Filter aktif:</span>
                <span>Menampilkan <strong>{{ $users->total() }}</strong> pengguna</span>
                @if(request('search')) <span class="px-2 py-0.5 rounded-md bg-white border border-blue-200 text-[11px]">Cari: "{{ request('search') }}"</span> @endif
                @if(request('role')) <span class="px-2 py-0.5 rounded-md bg-white border border-blue-200 text-[11px]">Role: {{ ucfirst(request('role')) }}</span> @endif
            </div>
            <a href="{{ route('users.index') }}" class="text-[11px] font-bold text-[#3B63F6] hover:underline">Reset Filter</a>
        </div>
        @endif
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                        <th class="py-3 px-4 w-12 text-center">No</th>
                        <th class="py-3 px-4">Nama Pengguna</th>
                        <th class="py-3 px-4">Email Login</th>
                        <th class="py-3 px-4">Role Akses</th>
                        <th class="py-3 px-4">Terdaftar</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($users as $index => $u)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3.5 px-4 text-center font-mono text-slate-500">{{ $index + 1 }}</td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-bold text-slate-900 block">{{ $u->name }}</span>
                            @if($u->id === Auth::id())
                                <span class="text-[10px] text-emerald-600 font-semibold">(Akun Anda Saat Ini)</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 font-mono text-slate-700 whitespace-nowrap">
                            {{ $u->email }}
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if($u->role === 'admin')
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200 flex items-center gap-1.5 w-max">
                                    <i class="fa-solid fa-shield-halved text-amber-600"></i>
                                    <span>Administrator</span>
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center gap-1.5 w-max">
                                    <i class="fa-solid fa-user-nurse text-emerald-600"></i>
                                    <span>Petugas UKS</span>
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                            {{ $u->created_at->format('d/m/Y') }}
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1.5" x-data="{ openDelete: false }">
                                <a href="{{ route('users.edit', $u) }}" class="p-1.5 rounded-lg text-slate-600 hover:text-amber-600 hover:bg-amber-50 transition" title="Ubah Akun">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                @if($u->id !== Auth::id())
                                <button type="button" @click="openDelete = true" class="p-1.5 rounded-lg text-slate-600 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus Akun">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>

                                <!-- Delete Modal -->
                                <div x-show="openDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
                                    <div @click.away="openDelete = false" class="bg-white rounded-2xl max-w-sm w-full p-6 text-center shadow-xl space-y-4">
                                        <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 mx-auto flex items-center justify-center text-xl">
                                            <i class="fa-solid fa-user-xmark"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-slate-900 text-base">Hapus Akun Pengguna?</h4>
                                            <p class="text-xs text-slate-500 mt-1">
                                                Apakah Anda yakin ingin menghapus akun <strong class="text-slate-800">{{ $u->name }}</strong>?
                                            </p>
                                        </div>
                                        <div class="flex items-center justify-center gap-2 pt-2">
                                            <button type="button" @click="openDelete = false" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold">
                                                Batal
                                            </button>
                                            <form action="{{ route('users.destroy', $u) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">
                                                    Ya, Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center">
                            <div class="inline-flex flex-col items-center gap-2">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center">
                                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                                </div>
                                @if(request()->anyFilled(['search', 'role']))
                                    <p class="text-sm font-semibold text-slate-700">Data tidak ditemukan</p>
                                    <p class="text-xs text-slate-500">
                                        @if(request('search'))
                                            Data pengguna untuk pencarian <strong>"{{ request('search') }}"</strong> tidak ada.
                                        @else
                                            Data pengguna dengan filter yang dipilih tidak ada.
                                        @endif
                                    </p>
                                    <a href="{{ route('users.index') }}" class="mt-1 px-3.5 py-1.5 rounded-lg bg-[#005A8D] hover:bg-[#004670] text-white text-xs font-semibold transition-colors">
                                        Reset Pencarian
                                    </a>
                                @else
                                    <p class="text-sm font-semibold text-slate-700">Belum ada data pengguna</p>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
