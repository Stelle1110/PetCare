@extends('layouts.tailwind')

@section('page-title','Detail Rekam Medis')
@section('page-subtitle', 'Informasi lengkap hasil pemeriksaan dan tindakan medis.')

@section('content')
<div class="space-y-6 max-w-4xl">

    {{-- Header --}}
    <div class="relative bg-gradient-to-r from-rose-500 to-pink-600 rounded-3xl p-6 md:p-8 text-white shadow-lg overflow-hidden">
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-xl"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center gap-6">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-3xl border-4 border-white/30 shadow-xl shrink-0">
                <i class="fa-solid fa-heart-pulse"></i>
            </div>
            <div class="flex-1">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="bg-white/20 text-white text-xs px-3 py-1 rounded-full font-mono">RM-{{ sprintf('%04d', $record->id) }}</span>
                    @php
                        $s = strtolower($record->treatment ?? '');
                        $status = 'Selesai';
                        $statusBg = 'bg-emerald-400/30';
                        if (str_contains($s, 'inap')) { $status = 'Rawat Inap'; $statusBg = 'bg-amber-400/30'; }
                        if (str_contains($s, 'operasi')) { $status = 'Operasi'; $statusBg = 'bg-rose-400/30'; }
                    @endphp
                    <span class="{{ $statusBg }} text-white text-xs px-3 py-1 rounded-full font-bold">{{ $status }}</span>
                </div>
                <h2 class="text-xl md:text-2xl font-bold">{{ $record->pet->pet_name ?? '-' }}</h2>
                <p class="text-rose-100 text-sm mt-1">
                    <i class="fa-solid fa-user-doctor mr-1"></i> Dr. {{ $record->veterinarian_name ?? 'Pemeriksa' }}
                    &bull; <i class="fa-regular fa-calendar ml-1 mr-1"></i>
                    {{ \Carbon\Carbon::parse($record->visit_date ?? $record->examination_date ?? $record->created_at)->format('d M Y') }}
                </p>
            </div>
            <div class="flex gap-3 shrink-0">
                <a href="{{ route('medical-records.edit', $record->id) }}" class="px-4 py-2 bg-white text-rose-600 hover:bg-rose-50 font-bold text-sm rounded-xl shadow-md transition-all flex items-center gap-2">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                </a>
                <a href="{{ route('medical-records.index') }}" class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white font-semibold text-sm rounded-xl transition-all flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- Detail Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- Info Pasien --}}
        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm">
            <h3 class="font-bold text-slate-800 dark:text-slate-100 text-sm mb-4 flex items-center gap-2">
                <i class="fa-solid fa-paw text-emerald-500"></i> Informasi Pasien
            </h3>
            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-0.5">Nama Hewan</p>
                    <p class="font-bold text-slate-800 dark:text-slate-100">{{ $record->pet->pet_name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-0.5">Spesies / Ras</p>
                    <p class="font-semibold text-slate-700 dark:text-slate-200">{{ $record->pet->species ?? '-' }} / {{ $record->pet->breed ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-0.5">Pemilik</p>
                    <p class="font-semibold text-slate-700 dark:text-slate-200">{{ $record->pet->owner->owner_name ?? '-' }}</p>
                    <p class="text-xs text-slate-400">{{ $record->pet->owner->phone ?? '' }}</p>
                </div>
                @if($record->pet)
                <a href="{{ route('pets.show', $record->pet->id) }}" class="block w-full text-center py-2 bg-emerald-50 dark:bg-emerald-900/30 hover:bg-emerald-100 text-emerald-600 dark:text-emerald-400 text-xs font-semibold rounded-xl transition-colors mt-2">
                    <i class="fa-solid fa-paw mr-1"></i> Lihat Profil Hewan
                </a>
                @endif
            </div>
        </div>

        {{-- Rekam Medis Detail --}}
        <div class="md:col-span-2 space-y-4">

            <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm">
                <h3 class="font-bold text-slate-800 dark:text-slate-100 text-sm mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-notes-medical text-blue-500"></i> Detail Pemeriksaan
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-slate-50 dark:bg-slate-900/50 p-4 rounded-xl border border-slate-100 dark:border-slate-700">
                        <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-2">Tanggal Kunjungan</p>
                        <p class="font-bold text-slate-800 dark:text-slate-100">
                            {{ $record->visit_date ? \Carbon\Carbon::parse($record->visit_date)->format('d M Y') : '-' }}
                        </p>
                    </div>
                    <div class="bg-slate-50 dark:bg-slate-900/50 p-4 rounded-xl border border-slate-100 dark:border-slate-700">
                        <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-2">Tanggal Pemeriksaan</p>
                        <p class="font-bold text-slate-800 dark:text-slate-100">
                            {{ $record->examination_date ? \Carbon\Carbon::parse($record->examination_date)->format('d M Y') : '-' }}
                        </p>
                    </div>
                    <div class="bg-rose-50/60 dark:bg-rose-900/20 p-4 rounded-xl border border-rose-100 dark:border-rose-800/40 col-span-full">
                        <p class="text-xs text-rose-600 dark:text-rose-400 uppercase font-semibold mb-2">Keluhan Awal</p>
                        <p class="text-slate-800 dark:text-slate-100">{{ $record->complaint ?? '-' }}</p>
                    </div>
                    <div class="bg-amber-50/60 dark:bg-amber-900/20 p-4 rounded-xl border border-amber-100 dark:border-amber-800/40 col-span-full">
                        <p class="text-xs text-amber-600 dark:text-amber-400 uppercase font-semibold mb-2">Diagnosa</p>
                        <p class="font-semibold text-slate-800 dark:text-slate-100">{{ $record->diagnosis ?? '-' }}</p>
                    </div>
                    <div class="bg-emerald-50/60 dark:bg-emerald-900/20 p-4 rounded-xl border border-emerald-100 dark:border-emerald-800/40 col-span-full">
                        <p class="text-xs text-emerald-600 dark:text-emerald-400 uppercase font-semibold mb-2">Tindakan / Pengobatan</p>
                        <p class="text-slate-800 dark:text-slate-100">{{ $record->treatment ?? '-' }}</p>
                    </div>
                    @if($record->notes)
                    <div class="bg-blue-50/60 dark:bg-blue-900/20 p-4 rounded-xl border border-blue-100 dark:border-blue-800/40 col-span-full">
                        <p class="text-xs text-blue-600 dark:text-blue-400 uppercase font-semibold mb-2">Catatan Tambahan</p>
                        <p class="text-slate-800 dark:text-slate-100 italic">{{ $record->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="flex gap-3 flex-wrap">
        <a href="{{ route('medical-records.edit', $record->id) }}" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm rounded-xl shadow-md transition-all flex items-center gap-2">
            <i class="fa-solid fa-pen-to-square"></i> Edit Rekam Medis
        </a>
        <a href="{{ route('medical-records.index') }}" class="px-5 py-2.5 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 font-semibold text-sm rounded-xl transition-colors flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>
        <form action="{{ route('medical-records.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Hapus rekam medis ini?')" class="ml-auto">
            @csrf @method('DELETE')
            <button class="px-5 py-2.5 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 hover:bg-rose-100 font-semibold text-sm rounded-xl transition-colors flex items-center gap-2 border border-rose-200 dark:border-rose-800">
                <i class="fa-solid fa-trash"></i> Hapus
            </button>
        </form>
    </div>

</div>
@endsection
