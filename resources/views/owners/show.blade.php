@extends('layouts.tailwind')

@section('page-title','Detail Pemilik')
@section('page-subtitle', 'Informasi lengkap pemilik beserta daftar hewan peliharaannya.')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="relative bg-gradient-to-r from-blue-500 to-indigo-600 rounded-3xl p-6 md:p-8 text-white shadow-lg overflow-hidden">
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-xl"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center gap-6">
            <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center text-4xl font-bold border-4 border-white/30 shadow-xl shrink-0">
                {{ strtoupper(substr($owner->owner_name, 0, 1)) }}
            </div>
            <div class="flex-1">
                <h2 class="text-2xl md:text-3xl font-bold mb-1">{{ $owner->owner_name }}</h2>
                <p class="text-blue-100 text-sm flex items-center gap-2"><i class="fa-solid fa-phone"></i> {{ $owner->phone ?? '-' }}</p>
                @if($owner->email)
                <p class="text-blue-100 text-sm flex items-center gap-2 mt-0.5"><i class="fa-solid fa-envelope"></i> {{ $owner->email }}</p>
                @endif
                <p class="text-blue-100 text-sm flex items-center gap-2 mt-0.5"><i class="fa-solid fa-location-dot"></i> {{ $owner->address ?? '-' }}</p>
            </div>
            <div class="flex gap-3 shrink-0">
                <a href="{{ route('owners.edit', $owner->id) }}" class="px-4 py-2 bg-white text-blue-600 hover:bg-blue-50 font-bold text-sm rounded-xl shadow-md transition-all flex items-center gap-2">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                </a>
                <a href="{{ route('owners.index') }}" class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white font-semibold text-sm rounded-xl transition-all flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- Stats & Info Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-paw"></i></div>
            <div>
                <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold">Total Hewan</p>
                <h4 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $owner->pets->count() }} Ekor</h4>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-heart-pulse"></i></div>
            <div>
                <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold">Total Rekam Medis</p>
                <h4 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $owner->pets->sum(fn($p) => $p->medicalRecords->count()) }}x</h4>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-hotel"></i></div>
            <div>
                <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold">Total Penitipan</p>
                <h4 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $owner->pets->sum(fn($p) => $p->boardingServices->count()) }}x</h4>
            </div>
        </div>
    </div>

    {{-- Daftar Hewan --}}
    <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-slate-800 dark:text-slate-100 text-base flex items-center gap-2">
                <i class="fa-solid fa-paw text-emerald-500"></i> Hewan Peliharaan ({{ $owner->pets->count() }} Ekor)
            </h3>
            <a href="{{ route('pets.create') }}" class="px-3 py-1.5 bg-emerald-600 text-white text-xs font-semibold rounded-xl hover:bg-emerald-700 transition-colors flex items-center gap-1">
                <i class="fa-solid fa-plus"></i> Tambah
            </a>
        </div>

        @if($owner->pets->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($owner->pets as $pet)
            <div class="group border border-slate-100 dark:border-slate-700 rounded-2xl overflow-hidden hover:shadow-md hover:border-emerald-200 dark:hover:border-emerald-700 transition-all">
                <div class="h-28 bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-5xl">
                    @if(stripos($pet->species, 'anjing') !== false || stripos($pet->species, 'dog') !== false)
                        🐶
                    @elseif(stripos($pet->species, 'kucing') !== false || stripos($pet->species, 'cat') !== false)
                        🐱
                    @else
                        🐾
                    @endif
                </div>
                <div class="p-4">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="font-bold text-slate-800 dark:text-slate-100">{{ $pet->pet_name }}</p>
                            <p class="text-xs text-slate-400 dark:text-slate-500">{{ $pet->species }} {{ $pet->breed ? '/ '.$pet->breed : '' }}</p>
                        </div>
                        <span class="bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 text-xs px-2 py-1 rounded-lg font-semibold">
                            {{ $pet->medicalRecords->count() }} <i class="fa-solid fa-heart-pulse ml-0.5"></i>
                        </span>
                    </div>
                    <a href="{{ route('pets.show', $pet->id) }}" class="block w-full text-center py-1.5 bg-slate-50 dark:bg-slate-700 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 hover:text-emerald-600 text-slate-500 dark:text-slate-400 text-xs font-semibold rounded-xl transition-colors mt-2">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-10 text-slate-400 dark:text-slate-500">
            <i class="fa-solid fa-paw text-4xl mb-3 block opacity-30"></i>
            <p>Belum ada hewan terdaftar untuk pemilik ini.</p>
            <a href="{{ route('pets.create') }}" class="inline-block mt-3 px-4 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition-colors">
                Daftarkan Hewan
            </a>
        </div>
        @endif
    </div>

    {{-- Action Buttons --}}
    <div class="flex gap-3 flex-wrap">
        <a href="{{ route('owners.edit', $owner->id) }}" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm rounded-xl shadow-md transition-all flex items-center gap-2">
            <i class="fa-solid fa-pen-to-square"></i> Edit Data
        </a>
        <a href="{{ route('owners.index') }}" class="px-5 py-2.5 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 font-semibold text-sm rounded-xl transition-colors flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        <form action="{{ route('owners.destroy', $owner->id) }}" method="POST" onsubmit="return confirm('Hapus data pemilik {{ $owner->owner_name }}? Tindakan ini tidak dapat dibatalkan.')" class="ml-auto">
            @csrf @method('DELETE')
            <button class="px-5 py-2.5 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 hover:bg-rose-100 font-semibold text-sm rounded-xl transition-colors flex items-center gap-2 border border-rose-200 dark:border-rose-800">
                <i class="fa-solid fa-trash"></i> Hapus
            </button>
        </form>
    </div>

</div>
@endsection