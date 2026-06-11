@extends('layouts.tailwind')

@section('page-title','Data Pemilik (Owners)')
@section('content')
<div class="relative bg-gradient-to-r from-teal-500 to-emerald-500 rounded-3xl p-6 md:p-8 text-white shadow-lg shadow-emerald-500/10 overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6 mb-6">
    <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-xl"></div>
    <div class="absolute right-1/3 -bottom-10 w-32 h-32 bg-amber-300/20 rounded-full blur-lg"></div>

    <div class="space-y-2 max-w-xl z-10 text-center md:text-left">
        <span class="bg-amber-400 text-slate-900 font-bold text-xs uppercase tracking-wider px-3 py-1 rounded-full shadow-sm">Manajemen Kontak</span>
        <h3 class="text-2xl md:text-3xl font-bold pt-2">Data Pemilik (Owners)</h3>
        <p class="text-emerald-50 text-sm md:text-base opacity-90">Kelola informasi kontak pelanggan tetap PetCare Klinik dengan mudah dan terpusat.</p>
        <div class="pt-4 flex justify-center md:justify-start">
            <a href="{{ route('owners.create') }}" class="px-5 py-2.5 bg-white text-emerald-600 hover:bg-slate-50 font-bold text-sm rounded-xl shadow-md transition-all flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Tambah Owner Baru
            </a>
        </div>
    </div>

    <div class="w-48 h-36 md:w-64 md:h-40 shrink-0 relative z-10">
        <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?w=400&auto=format&fit=crop&q=80" alt="Pet Owner" class="w-full h-full object-cover rounded-2xl shadow-xl border-4 border-white/20 transform rotate-2 hover:rotate-0 transition-transform duration-300">
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
    <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4 transition-colors">
        <div class="w-12 h-12 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-users"></i></div>
        <div>
            <p class="text-xs text-slate-400 dark:text-slate-500 font-medium uppercase tracking-wider">Total Pemilik Terdaftar</p>
            <h4 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $totalOwners ?? 0 }}</h4>
        </div>
    </div>
    <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4 transition-colors">
        <div class="w-12 h-12 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-user-check"></i></div>
        <div>
            <p class="text-xs text-slate-400 dark:text-slate-500 font-medium uppercase tracking-wider">Pemilik Baru Bulan Ini</p>
            <h4 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $activeThisMonth ?? 0 }}</h4>
        </div>
    </div>
</div>

<form action="{{ route('owners.index') }}" method="GET" class="flex items-center gap-4 bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm mt-6 transition-colors">
    <div class="relative flex-1">
        <i class="fa-solid fa-magnifying-glass absolute left-4 top-3.5 text-slate-400 text-sm"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama owner, nomor telepon, atau alamat..." class="w-full pl-11 pr-4 py-2.5 bg-slate-50 dark:bg-slate-900 dark:text-slate-200 dark:placeholder-slate-500 border border-slate-200 dark:border-slate-600 rounded-xl text-sm focus:outline-none focus:border-emerald-500 transition-colors">
    </div>
    <button type="submit" class="px-5 py-2.5 bg-emerald-600 text-white font-semibold text-sm rounded-xl hover:bg-emerald-700 transition-colors">Cari</button>
</form>

<div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden mt-6 transition-colors">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 text-slate-400 dark:text-slate-500 text-xs font-semibold uppercase">
                    <th class="py-4 px-6">ID Owner</th>
                    <th class="py-4 px-6">Nama Lengkap</th>
                    <th class="py-4 px-6">No. Telepon</th>
                    <th class="py-4 px-6 text-center">Jml Hewan</th>
                    <th class="py-4 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-slate-100 dark:divide-slate-700 text-slate-600 dark:text-slate-300">
                @foreach($owners ?? [] as $owner)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                    <td class="py-4 px-6 font-mono font-semibold text-emerald-600 dark:text-emerald-400">OWN-{{ sprintf('%03d', $owner->id) }}</td>
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-300 font-bold flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($owner->owner_name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-medium text-slate-800 dark:text-slate-100">{{ $owner->owner_name }}</p>
                                <p class="text-xs text-slate-400 dark:text-slate-500 truncate max-w-[150px]">{{ $owner->address ?? '-' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">{{ $owner->phone ?? '-' }}</td>
                    <td class="py-4 px-6 text-center">
                        <span class="bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 text-xs px-2.5 py-1 rounded-full font-semibold">{{ $owner->pets_count ?? 0 }} Ekor</span>
                    </td>
                    <td class="py-4 px-6 flex justify-center gap-2">
                        <a href="{{ route('owners.show', $owner->id) }}" class="p-2 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 dark:hover:bg-emerald-900/50 rounded-lg transition-colors" title="Lihat Detail"><i class="fa-solid fa-eye"></i></a>
                        <a href="{{ route('owners.edit', $owner->id) }}" class="p-2 bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 hover:bg-amber-100 dark:hover:bg-amber-900/50 rounded-lg transition-colors"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form action="{{ route('owners.destroy', $owner->id) }}" method="POST" onsubmit="return confirm('Hapus owner ini?')">
                            @csrf @method('DELETE')
                            <button class="p-2 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 hover:bg-rose-100 dark:hover:bg-rose-900/50 rounded-lg transition-colors"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
                @if(empty($owners) || count($owners)===0)
                <tr><td colspan="5" class="py-6 px-6 text-center text-slate-400 dark:text-slate-500">Belum ada data pemilik.</td></tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

@endsection