@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Kelola Pengguna Sistem (Admin & Petugas)')

@section('content')
<div class="space-y-6">

    <!-- Header & Action -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Daftar Akun Pengguna UKS</h2>
            <p class="text-xs text-slate-500">Kelola hak akses role Administrator dan Petugas Pelayanan UKS</p>
        </div>
        <a href="{{ route('users.create') }}" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs transition flex items-center gap-2 shadow-sm shadow-rose-600/30">
            <i class="fa-solid fa-user-plus"></i>
            <span>Tambah Pengguna Baru</span>
        </a>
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
                        <th class="py-3 px-4 text-center">Kunjungan Dicatat</th>
                        <th class="py-3 px-4">Terdaftar</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @foreach($users as $index => $u)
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
                        <td class="py-3.5 px-4 text-center whitespace-nowrap font-bold text-slate-700">
                            {{ $u->kunjungans_count }}x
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
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
