@extends('layouts.tailwind')

@section('page-title','Detail Penitipan')
@section('page-subtitle', 'Informasi lengkap layanan penitipan hewan.')

@section('content')
@php
    $checkIn = \Carbon\Carbon::parse($service->check_in_date);
    $checkOut = \Carbon\Carbon::parse($service->check_out_date);
    $duration = $checkIn->diffInDays($checkOut);
    $s = strtolower($service->status ?? '');
    $isActive = !str_contains($s, 'checked out') && !str_contains($s, 'selesai') && !str_contains($s, 'cancelled');
    $statusConfig = match(true) {
        str_contains($s, 'checked in') || str_contains($s, 'active') => ['label' => $service->status, 'bg' => 'emerald', 'icon' => 'fa-door-open'],
        str_contains($s, 'booked') => ['label' => $service->status, 'bg' => 'blue', 'icon' => 'fa-calendar-check'],
        str_contains($s, 'checked out') || str_contains($s, 'selesai') => ['label' => $service->status, 'bg' => 'slate', 'icon' => 'fa-check-double'],
        str_contains($s, 'cancelled') => ['label' => $service->status, 'bg' => 'rose', 'icon' => 'fa-ban'],
        default => ['label' => $service->status ?? 'Active', 'bg' => 'amber', 'icon' => 'fa-door-open'],
    };
@endphp

<div class="space-y-6 max-w-4xl">

    {{-- Header --}}
    <div class="relative bg-gradient-to-r from-purple-500 to-indigo-600 rounded-3xl p-6 md:p-8 text-white shadow-lg overflow-hidden">
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-xl"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center gap-6">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-3xl border-4 border-white/30 shadow-xl shrink-0">
                <i class="fa-solid fa-hotel"></i>
            </div>
            <div class="flex-1">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="bg-white/20 text-white text-xs px-3 py-1 rounded-full font-mono">Kamar {{ sprintf('%02d', $service->id) }}</span>
                    <span class="bg-{{ $statusConfig['bg'] }}-400/30 text-white text-xs px-3 py-1 rounded-full font-bold">
                        <i class="fa-solid {{ $statusConfig['icon'] }} mr-1"></i>{{ $statusConfig['label'] }}
                    </span>
                    @if($isActive && $checkOut->isPast())
                        <span class="bg-rose-500 text-white text-[10px] font-bold px-2 py-1 rounded-full animate-pulse">⚠️ Overdue</span>
                    @endif
                </div>
                <h2 class="text-xl md:text-2xl font-bold">{{ $service->pet->pet_name ?? '-' }}</h2>
                <p class="text-purple-100 text-sm mt-1">
                    {{ $checkIn->format('d M Y') }} → {{ $checkOut->format('d M Y') }}
                    &bull; <strong>{{ $duration }} hari</strong>
                </p>
            </div>
            <div class="flex gap-3 shrink-0">
                <a href="{{ route('boarding-services.edit', $service->id) }}" class="px-4 py-2 bg-white text-purple-600 hover:bg-purple-50 font-bold text-sm rounded-xl shadow-md transition-all flex items-center gap-2">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                </a>
                <a href="{{ route('boarding-services.index') }}" class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white font-semibold text-sm rounded-xl transition-all flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- Detail Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- Info Tamu --}}
        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm">
            <h3 class="font-bold text-slate-800 dark:text-slate-100 text-sm mb-4 flex items-center gap-2">
                <i class="fa-solid fa-paw text-emerald-500"></i> Informasi Tamu
            </h3>
            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-0.5">Nama Hewan</p>
                    <p class="font-bold text-slate-800 dark:text-slate-100">{{ $service->pet->pet_name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-0.5">Spesies / Ras</p>
                    <p class="font-semibold text-slate-700 dark:text-slate-200">{{ $service->pet->species ?? '-' }} / {{ $service->pet->breed ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-0.5">Pemilik</p>
                    <p class="font-semibold text-slate-700 dark:text-slate-200">{{ $service->pet->owner->owner_name ?? '-' }}</p>
                    <p class="text-xs text-slate-400">{{ $service->pet->owner->phone ?? '' }}</p>
                </div>
                @if($service->pet)
                <a href="{{ route('pets.show', $service->pet->id) }}" class="block w-full text-center py-2 bg-emerald-50 dark:bg-emerald-900/30 hover:bg-emerald-100 text-emerald-600 dark:text-emerald-400 text-xs font-semibold rounded-xl transition-colors mt-2">
                    <i class="fa-solid fa-paw mr-1"></i> Lihat Profil Hewan
                </a>
                @endif
            </div>
        </div>

        {{-- Detail Penitipan --}}
        <div class="md:col-span-2 space-y-4">
            <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm">
                <h3 class="font-bold text-slate-800 dark:text-slate-100 text-sm mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-calendar-days text-purple-500"></i> Detail Reservasi
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-blue-50/60 dark:bg-blue-900/20 p-4 rounded-xl border border-blue-100 dark:border-blue-800/40">
                        <p class="text-xs text-blue-600 dark:text-blue-400 uppercase font-semibold mb-1"><i class="fa-solid fa-plane-arrival mr-1"></i> Check-In</p>
                        <p class="font-bold text-slate-800 dark:text-slate-100 text-lg">{{ $checkIn->format('d M Y') }}</p>
                        <p class="text-xs text-slate-400">{{ $checkIn->format('l') }}</p>
                    </div>
                    <div class="bg-purple-50/60 dark:bg-purple-900/20 p-4 rounded-xl border border-purple-100 dark:border-purple-800/40">
                        <p class="text-xs text-purple-600 dark:text-purple-400 uppercase font-semibold mb-1"><i class="fa-solid fa-plane-departure mr-1"></i> Check-Out</p>
                        <p class="font-bold text-slate-800 dark:text-slate-100 text-lg">{{ $checkOut->format('d M Y') }}</p>
                        <p class="text-xs text-slate-400">{{ $checkOut->format('l') }}</p>
                    </div>
                    <div class="bg-slate-50 dark:bg-slate-900/50 p-4 rounded-xl border border-slate-100 dark:border-slate-700">
                        <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-1">Durasi</p>
                        <p class="font-bold text-slate-800 dark:text-slate-100 text-lg">{{ $duration }} Hari</p>
                    </div>
                    <div class="bg-emerald-50/60 dark:bg-emerald-900/20 p-4 rounded-xl border border-emerald-100 dark:border-emerald-800/40">
                        <p class="text-xs text-emerald-600 dark:text-emerald-400 uppercase font-semibold mb-1">Total Biaya</p>
                        <p class="font-bold text-slate-800 dark:text-slate-100 text-lg">Rp {{ number_format($service->boarding_fee ?? 0, 0, ',', '.') }}</p>
                    </div>
                    <div class="col-span-2 bg-slate-50 dark:bg-slate-900/50 p-4 rounded-xl border border-slate-100 dark:border-slate-700">
                        <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-1">Status</p>
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-bold
                            {{ $statusConfig['bg'] == 'emerald' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' :
                               ($statusConfig['bg'] == 'blue' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400' :
                               ($statusConfig['bg'] == 'rose' ? 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400' :
                               'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300')) }}">
                            <i class="fa-solid {{ $statusConfig['icon'] }}"></i> {{ $statusConfig['label'] }}
                        </span>
                    </div>
                    @if($service->notes)
                    <div class="col-span-2 bg-amber-50/60 dark:bg-amber-900/20 p-4 rounded-xl border border-amber-100 dark:border-amber-800/40">
                        <p class="text-xs text-amber-600 dark:text-amber-400 uppercase font-semibold mb-1">Catatan Khusus</p>
                        <p class="text-slate-800 dark:text-slate-100 italic">"{{ $service->notes }}"</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
        <form action="{{ route('boarding-services.destroy', $service->id) }}" method="POST" onsubmit="return confirm('Hapus data penitipan ini?')" class="ml-auto">
            @csrf @method('DELETE')
            <button class="px-5 py-2.5 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 hover:bg-rose-100 font-semibold text-sm rounded-xl transition-colors flex items-center gap-2 border border-rose-200 dark:border-rose-800">
                <i class="fa-solid fa-trash"></i> Hapus
            </button>
        </form>
    </div>

</div>
@endsection
