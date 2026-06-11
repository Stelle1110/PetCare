@extends('layouts.tailwind')

@section('page-title','Penitipan Hewan (Boarding)')
@section('content')
<div class="relative bg-gradient-to-r from-teal-500 to-emerald-500 rounded-3xl p-6 md:p-8 text-white shadow-lg shadow-emerald-500/10 overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6 mb-6">
    <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-xl"></div>
    <div class="absolute right-1/3 -bottom-10 w-32 h-32 bg-amber-300/20 rounded-full blur-lg"></div>

    <div class="space-y-2 max-w-xl z-10 text-center md:text-left">
        <span class="bg-amber-400 text-slate-900 font-bold text-xs uppercase tracking-wider px-3 py-1 rounded-full shadow-sm">Pet Hotel</span>
        <h3 class="text-2xl md:text-3xl font-bold pt-2">Boarding Management</h3>
        <p class="text-emerald-50 text-sm md:text-base opacity-90">Monitoring status ketersediaan slot kandang inap hewan. Atur jadwal check-in dan check-out dengan mudah.</p>
        <div class="pt-4 flex justify-center md:justify-start">
            <a href="{{ route('boarding-services.create') }}" class="px-5 py-2.5 bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold text-sm rounded-xl shadow-md transition-all flex items-center gap-2">
                <i class="fa-solid fa-calendar-check"></i> Check-In Kamar Baru
            </a>
        </div>
    </div>

    <div class="w-48 h-36 md:w-64 md:h-40 shrink-0 relative z-10">
        <img src="https://images.unsplash.com/photo-1541599540903-216a46ca1dc0?w=400&auto=format&fit=crop&q=80" alt="Pet Boarding" class="w-full h-full object-cover rounded-2xl shadow-xl border-4 border-white/20 transform rotate-2 hover:rotate-0 transition-transform duration-300">
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
    <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4 transition-colors">
        <div class="w-12 h-12 bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-door-open"></i></div>
        <div>
            <p class="text-xs text-slate-400 dark:text-slate-500 font-medium uppercase tracking-wider">Kamar Sedang Terisi</p>
            <h4 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $totalActive ?? 0 }} Kandang</h4>
        </div>
    </div>
    <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4 transition-colors">
        <div class="w-12 h-12 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-check-double"></i></div>
        <div>
            <p class="text-xs text-slate-400 dark:text-slate-500 font-medium uppercase tracking-wider">Reservasi Selesai</p>
            <h4 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $totalCompleted ?? 0 }} Reservasi</h4>
        </div>
    </div>
</div>

<form action="{{ route('boarding-services.index') }}" method="GET" class="flex items-center gap-4 bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm mt-6 transition-colors">
    <div class="relative flex-1">
        <i class="fa-solid fa-magnifying-glass absolute left-4 top-3.5 text-slate-400 text-sm"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor kamar (contoh: Kamar 01), status, atau nama hewan..." class="w-full pl-11 pr-4 py-2.5 bg-slate-50 dark:bg-slate-900 dark:text-slate-200 dark:placeholder-slate-500 border border-slate-200 dark:border-slate-600 rounded-xl text-sm focus:outline-none focus:border-emerald-500 transition-colors">
    </div>
    <button type="submit" class="px-5 py-2.5 bg-emerald-600 text-white font-semibold text-sm rounded-xl hover:bg-emerald-700 transition-colors">Cari</button>
</form>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
    @foreach($services ?? [] as $s)
    @php
        $sLower = strtolower($s->status ?? '');
        $isTerisi = str_contains($sLower, 'checked in') || str_contains($sLower, 'booked') || str_contains($sLower, 'active');
        $isCancelled = str_contains($sLower, 'cancelled') || str_contains($sLower, 'batal');
        $isDone = str_contains($sLower, 'checked out') || str_contains($sLower, 'selesai');
        $borderCol = $isTerisi ? 'border-amber-400 shadow-amber-100 dark:shadow-amber-900/20' : ($isCancelled ? 'border-rose-300 dark:border-rose-800 opacity-70' : 'border-slate-200 dark:border-slate-600 opacity-80');
        $statusLabel = $isTerisi ? strtoupper($s->status) : ($isCancelled ? 'CANCELLED' : 'SELESAI');
        $statusBg = $isTerisi ? 'amber' : ($isCancelled ? 'rose' : 'emerald');
        $checkIn = \Carbon\Carbon::parse($s->check_in_date);
        $checkOut = \Carbon\Carbon::parse($s->check_out_date);
        $daysLeft = $isTerisi ? max(0, now()->diffInDays($checkOut, false)) : 0;
    @endphp
    <div class="bg-white dark:bg-slate-800 rounded-2xl border-2 p-5 shadow-sm space-y-4 relative {{ $borderCol }} hover:-translate-y-1 transition-transform group">
        @if($isTerisi && $daysLeft <= 1)
        <span class="absolute -top-3 -right-3 bg-rose-500 text-white text-[10px] font-bold px-2 py-1 rounded-full shadow-md animate-bounce">Segera Check-out</span>
        @endif
        <div class="flex justify-between items-start">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg shrink-0 bg-{{ $statusBg }}-50 dark:bg-{{ $statusBg }}-900/30 text-{{ $statusBg }}-600 dark:text-{{ $statusBg }}-400">
                    <i class="fa-solid fa-door-closed"></i>
                </div>
                <div>
                    <h4 class="font-bold text-slate-800 dark:text-slate-100 text-base">Kamar {{ sprintf('%02d', $s->id) }}</h4>
                    <span class="bg-{{ $statusBg }}-100 dark:bg-{{ $statusBg }}-900/30 text-{{ $statusBg }}-800 dark:text-{{ $statusBg }}-400 font-bold text-[9px] px-2 py-0.5 rounded-full uppercase tracking-wider">{{ $statusLabel }}</span>
                </div>
            </div>
        </div>
        <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-xl text-xs space-y-2 text-slate-600 dark:text-slate-400 border border-slate-100 dark:border-slate-700">
            @if($isTerisi)
            <p class="flex items-center justify-between"><strong class="text-slate-400 dark:text-slate-500">Tamu:</strong> <span class="font-bold text-slate-700 dark:text-slate-200">{{ $s->pet->pet_name ?? '-' }} ({{ $s->pet->species ?? '-' }})</span></p>
            <p class="flex items-center justify-between"><strong class="text-slate-400 dark:text-slate-500">Durasi:</strong> <span class="font-medium">{{ $checkIn->format('d M') }} - {{ $checkOut->format('d M') }}</span></p>
            @if($s->notes)
            <p class="pt-1 border-t border-slate-200 dark:border-slate-700 mt-1 italic text-slate-500 dark:text-slate-400 text-center">"{{ Str::limit($s->notes, 30) }}"</p>
            @endif
            @else
            <p class="text-center py-2 text-slate-400 dark:text-slate-500">Kamar Siap Digunakan</p>
            @endif
        </div>
        <div class="flex gap-2">
            <a href="{{ route('boarding-services.show', $s->id) }}" class="flex-1 flex justify-center items-center gap-1 py-2 bg-slate-100 dark:bg-slate-700 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 hover:text-emerald-600 dark:hover:text-emerald-400 text-slate-600 dark:text-slate-300 font-semibold text-xs rounded-xl transition-colors"><i class="fa-solid fa-eye"></i> Detail</a>
            <a href="{{ route('boarding-services.edit', $s->id) }}" class="flex-1 flex justify-center items-center gap-1 py-2 bg-slate-800 dark:bg-slate-600 hover:bg-slate-900 dark:hover:bg-slate-500 text-white font-semibold text-xs rounded-xl transition-colors"><i class="fa-solid fa-pen"></i> Kelola</a>
        </div>
    </div>
    @endforeach

    @if(empty($services) || count($services)===0)
    <div class="col-span-full text-center text-slate-400 dark:text-slate-500 bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-100 dark:border-slate-700 transition-colors">Belum ada data penitipan.</div>
    @endif
</div>

@endsection
