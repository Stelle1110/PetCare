@extends('layouts.tailwind')

@section('page-title','Detail Pasien Bulu')
@section('page-subtitle', 'Profil lengkap dan riwayat kesehatan hewan peliharaan.')

@section('content')
<div class="space-y-6">

    {{-- Header Card --}}
    <div class="relative bg-gradient-to-r from-emerald-500 to-teal-500 rounded-3xl p-6 md:p-8 text-white shadow-lg overflow-hidden">
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-xl"></div>
        <div class="absolute right-1/3 -bottom-8 w-28 h-28 bg-amber-300/20 rounded-full blur-lg"></div>

        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center gap-6">
            <div class="w-24 h-24 rounded-2xl overflow-hidden border-4 border-white/30 shadow-xl shrink-0 bg-white/10 flex items-center justify-center text-5xl">
                @if($pet->photo)
                    <img src="{{ asset('storage/' . $pet->photo) }}" alt="{{ $pet->pet_name }}" class="w-full h-full object-cover">
                @elseif(stripos($pet->species, 'anjing') !== false || stripos($pet->species, 'dog') !== false)
                    🐶
                @elseif(stripos($pet->species, 'kucing') !== false || stripos($pet->species, 'cat') !== false)
                    🐱
                @else
                    🐾
                @endif
            </div>
            <div class="flex-1">
                <div class="flex flex-wrap items-center gap-3 mb-2">
                    <h2 class="text-2xl md:text-3xl font-bold">{{ $pet->pet_name }}</h2>
                    <span class="bg-amber-400 text-slate-900 font-bold text-xs px-3 py-1 rounded-full uppercase tracking-wider">{{ $pet->species }}</span>
                    @if($pet->gender)
                        <span class="bg-white/20 text-white text-xs px-2 py-0.5 rounded-full">
                            {{ $pet->gender == 'Male' ? '♂ Jantan' : '♀ Betina' }}
                        </span>
                    @endif
                </div>
                <p class="text-emerald-100 text-sm">Ras: <strong class="text-white">{{ $pet->breed ?? '-' }}</strong> &bull; Pemilik: <strong class="text-white">{{ $pet->owner->owner_name ?? '-' }}</strong></p>
                @if($age)
                    <p class="text-emerald-100 text-sm mt-1">🎂 Lahir: <strong class="text-white">{{ \Carbon\Carbon::parse($pet->birth_date)->format('d M Y') }}</strong> &bull; Umur: <strong class="text-white">{{ $age }}</strong></p>
                @endif
            </div>
            <div class="flex gap-3 shrink-0">
                <a href="{{ route('pets.edit', $pet->id) }}" class="px-4 py-2 bg-white text-emerald-600 hover:bg-emerald-50 font-bold text-sm rounded-xl shadow-md transition-all flex items-center gap-2">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                </a>
                <a href="{{ route('pets.index') }}" class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white font-semibold text-sm rounded-xl transition-all flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- 💪 FITUR UNIK: Health Score Card --}}
        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-slate-800 dark:text-slate-100 text-base">💪 Pet Health Score</h3>
                <span class="text-xs text-slate-400 dark:text-slate-500">Skor Otomatis</span>
            </div>

            {{-- Score Ring --}}
            <div class="flex flex-col items-center py-4">
                <div class="relative w-32 h-32">
                    <svg class="w-32 h-32 -rotate-90" viewBox="0 0 120 120">
                        <circle cx="60" cy="60" r="54" fill="none" stroke="#e2e8f0" stroke-width="10"/>
                        <circle cx="60" cy="60" r="54" fill="none"
                            stroke="{{ $healthColor == 'emerald' ? '#10b981' : ($healthColor == 'blue' ? '#3b82f6' : ($healthColor == 'amber' ? '#f59e0b' : '#f43f5e')) }}"
                            stroke-width="10"
                            stroke-linecap="round"
                            stroke-dasharray="{{ round(2 * 3.14159 * 54) }}"
                            stroke-dashoffset="{{ round(2 * 3.14159 * 54 * (1 - $healthScore / 100)) }}"
                            class="transition-all duration-1000"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-3xl font-bold text-slate-800 dark:text-slate-100">{{ $healthScore }}</span>
                        <span class="text-xs text-slate-400">/100</span>
                    </div>
                </div>
                <span class="mt-3 px-4 py-1.5 rounded-full font-bold text-sm
                    {{ $healthColor == 'emerald' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' :
                       ($healthColor == 'blue' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400' :
                       ($healthColor == 'amber' ? 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400' :
                       'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400')) }}">
                    {{ $healthLabel }}
                </span>
            </div>

            <div class="space-y-2.5 text-sm border-t border-slate-100 dark:border-slate-700 pt-4">
                <div class="flex justify-between items-center">
                    <span class="text-slate-500 dark:text-slate-400 flex items-center gap-2"><i class="fa-solid fa-heart-pulse text-rose-400 w-4"></i> Total Kunjungan</span>
                    <span class="font-bold text-slate-800 dark:text-slate-100">{{ $pet->medicalRecords->count() }}x</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-500 dark:text-slate-400 flex items-center gap-2"><i class="fa-solid fa-hotel text-purple-400 w-4"></i> Total Penitipan</span>
                    <span class="font-bold text-slate-800 dark:text-slate-100">{{ $pet->boardingServices->count() }}x</span>
                </div>
                @if($lastVisitDaysAgo !== null)
                <div class="flex justify-between items-center">
                    <span class="text-slate-500 dark:text-slate-400 flex items-center gap-2"><i class="fa-regular fa-clock text-blue-400 w-4"></i> Kunjungan Terakhir</span>
                    <span class="font-bold text-slate-800 dark:text-slate-100">{{ $lastVisitDaysAgo }} hari lalu</span>
                </div>
                @endif
            </div>

            <a href="{{ route('medical-records.create') }}" class="block w-full text-center py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-xl transition-colors">
                <i class="fa-solid fa-file-medical mr-1"></i> Tambah Rekam Medis
            </a>
        </div>

        {{-- Detail Info + Riwayat --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Info Grid --}}
            <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm">
                <h3 class="font-bold text-slate-800 dark:text-slate-100 text-base mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-emerald-500"></i> Informasi Hewan
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-xl">
                        <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-1">Nama</p>
                        <p class="font-bold text-slate-800 dark:text-slate-100">{{ $pet->pet_name }}</p>
                    </div>
                    <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-xl">
                        <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-1">Spesies</p>
                        <p class="font-bold text-slate-800 dark:text-slate-100">{{ $pet->species ?? '-' }}</p>
                    </div>
                    <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-xl">
                        <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-1">Ras</p>
                        <p class="font-bold text-slate-800 dark:text-slate-100">{{ $pet->breed ?? '-' }}</p>
                    </div>
                    <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-xl">
                        <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-1">Jenis Kelamin</p>
                        <p class="font-bold text-slate-800 dark:text-slate-100">{{ $pet->gender == 'Male' ? 'Jantan' : ($pet->gender == 'Female' ? 'Betina' : '-') }}</p>
                    </div>
                    <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-xl">
                        <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-1">Tanggal Lahir</p>
                        <p class="font-bold text-slate-800 dark:text-slate-100">{{ $pet->birth_date ? \Carbon\Carbon::parse($pet->birth_date)->format('d M Y') : '-' }}</p>
                    </div>
                    <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-xl">
                        <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-1">Umur</p>
                        <p class="font-bold text-slate-800 dark:text-slate-100">{{ $age ?? '-' }}</p>
                    </div>
                    @if($pet->weight)
                    <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-xl">
                        <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-1">⚖️ Berat Badan</p>
                        <p class="font-bold text-slate-800 dark:text-slate-100">{{ $pet->weight }} kg</p>
                    </div>
                    @endif
                    @if($pet->color)
                    <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-xl">
                        <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-1">🎨 Warna</p>
                        <p class="font-bold text-slate-800 dark:text-slate-100">{{ $pet->color }}</p>
                    </div>
                    @endif
                    <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-xl col-span-2 md:col-span-3">
                        <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-1">Pemilik</p>
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center text-xs font-bold">
                                {{ strtoupper(substr($pet->owner->owner_name ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 dark:text-slate-100">{{ $pet->owner->owner_name ?? '-' }}</p>
                                <p class="text-xs text-slate-400">{{ $pet->owner->phone ?? '' }}</p>
                            </div>
                            @if($pet->owner)
                            <a href="{{ route('owners.show', $pet->owner->id) }}" class="ml-auto text-xs text-emerald-600 dark:text-emerald-400 hover:underline">Lihat profil →</a>
                        @endif
                    </div>
                </div>
                @if($pet->notes)
                <div class="mt-4 bg-amber-50/60 dark:bg-amber-900/20 p-4 rounded-xl border border-amber-100 dark:border-amber-800/40">
                    <p class="text-xs text-amber-600 dark:text-amber-400 uppercase font-semibold mb-1">📋 Catatan Khusus</p>
                    <p class="text-slate-700 dark:text-slate-200 text-sm">{{ $pet->notes }}</p>
                </div>
                @endif
                </div>
            </div>

            {{-- Riwayat Medis --}}
            @if($pet->medicalRecords->count() > 0)
            <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-slate-800 dark:text-slate-100 text-base flex items-center gap-2">
                        <i class="fa-solid fa-heart-pulse text-rose-500"></i> Riwayat Rekam Medis
                    </h3>
                    <a href="{{ route('medical-records.index') }}?search={{ $pet->pet_name }}" class="text-xs text-emerald-600 dark:text-emerald-400 hover:underline">Lihat semua →</a>
                </div>
                <div class="space-y-3">
                    @foreach($pet->medicalRecords->take(3) as $rec)
                    <div class="flex items-start gap-3 p-3 bg-slate-50 dark:bg-slate-900/50 rounded-xl border border-slate-100 dark:border-slate-700">
                        <div class="w-8 h-8 bg-rose-100 dark:bg-rose-900/30 text-rose-500 rounded-lg flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-stethoscope text-xs"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $rec->diagnosis ?? $rec->complaint ?? 'Pemeriksaan Umum' }}</p>
                            <p class="text-xs text-slate-400">Dr. {{ $rec->veterinarian_name ?? 'Dokter' }} &bull; {{ \Carbon\Carbon::parse($rec->visit_date ?? $rec->examination_date ?? $rec->created_at)->format('d M Y') }}</p>
                        </div>
                        <a href="{{ route('medical-records.show', $rec->id) }}" class="shrink-0 text-xs text-slate-400 hover:text-emerald-500 transition-colors">
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="flex gap-3 flex-wrap">
        <a href="{{ route('pets.edit', $pet->id) }}" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm rounded-xl shadow-md transition-all flex items-center gap-2">
            <i class="fa-solid fa-pen-to-square"></i> Edit Data
        </a>
        <a href="{{ route('boarding-services.create') }}" class="px-5 py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-semibold text-sm rounded-xl shadow-md transition-all flex items-center gap-2">
            <i class="fa-solid fa-hotel"></i> Tambah Penitipan
        </a>
        <a href="{{ route('pets.index') }}" class="px-5 py-2.5 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 font-semibold text-sm rounded-xl transition-colors flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>
        <form action="{{ route('pets.destroy', $pet->id) }}" method="POST" onsubmit="return confirm('Hapus data hewan {{ $pet->pet_name }}? Tindakan ini tidak dapat dibatalkan.')" class="ml-auto">
            @csrf @method('DELETE')
            <button class="px-5 py-2.5 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 hover:bg-rose-100 dark:hover:bg-rose-900/50 font-semibold text-sm rounded-xl transition-colors flex items-center gap-2 border border-rose-200 dark:border-rose-800">
                <i class="fa-solid fa-trash"></i> Hapus
            </button>
        </form>
    </div>

</div>
@endsection
