@extends('layouts.tailwind')

@section('page-title','Rekam Medis')
@section('content')
<div class="relative bg-gradient-to-r from-teal-500 to-emerald-500 rounded-3xl p-6 md:p-8 text-white shadow-lg shadow-emerald-500/10 overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6 mb-6">
    <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-xl"></div>
    <div class="absolute right-1/3 -bottom-10 w-32 h-32 bg-amber-300/20 rounded-full blur-lg"></div>

    <div class="space-y-2 max-w-xl z-10 text-center md:text-left">
        <span class="bg-amber-400 text-slate-900 font-bold text-xs uppercase tracking-wider px-3 py-1 rounded-full shadow-sm">Riwayat Kesehatan</span>
        <h3 class="text-2xl md:text-3xl font-bold pt-2">Histori Rekam Medis Pasien</h3>
        <p class="text-emerald-50 text-sm md:text-base opacity-90">Log hasil pemeriksaan kesehatan, keluhan, dan tindakan medis untuk setiap pasien bulu.</p>
        <div class="pt-4 flex justify-center md:justify-start">
            <a href="{{ route('medical-records.create') }}" class="px-5 py-2.5 bg-white text-emerald-600 hover:bg-slate-50 font-bold text-sm rounded-xl shadow-md transition-all flex items-center gap-2">
                <i class="fa-solid fa-file-medical"></i> Catat Rekam Medis Baru
            </a>
        </div>
    </div>

    <div class="w-48 h-36 md:w-64 md:h-40 shrink-0 relative z-10">
        <img src="https://images.unsplash.com/photo-1629909613654-28e377c37b09?w=400&auto=format&fit=crop&q=80" alt="Veterinary" class="w-full h-full object-cover rounded-2xl shadow-xl border-4 border-white/20 transform rotate-2 hover:rotate-0 transition-transform duration-300">
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
    <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4 transition-colors">
        <div class="w-12 h-12 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-notes-medical"></i></div>
        <div>
            <p class="text-xs text-slate-400 dark:text-slate-500 font-medium uppercase tracking-wider">Total Rekam Medis</p>
            <h4 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $totalRecords ?? 0 }}</h4>
        </div>
    </div>
    <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4 transition-colors">
        <div class="w-12 h-12 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-calendar-check"></i></div>
        <div>
            <p class="text-xs text-slate-400 dark:text-slate-500 font-medium uppercase tracking-wider">Kunjungan Bulan Ini</p>
            <h4 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $thisMonthRecords ?? 0 }}</h4>
        </div>
    </div>
</div>

<form action="{{ route('medical-records.index') }}" method="GET" class="flex items-center gap-4 bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm mt-6 transition-colors">
    <div class="relative flex-1">
        <i class="fa-solid fa-magnifying-glass absolute left-4 top-3.5 text-slate-400 text-sm"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari diagnosa, tindakan, nama dokter, atau nama pasien..." class="w-full pl-11 pr-4 py-2.5 bg-slate-50 dark:bg-slate-900 dark:text-slate-200 dark:placeholder-slate-500 border border-slate-200 dark:border-slate-600 rounded-xl text-sm focus:outline-none focus:border-emerald-500 transition-colors">
    </div>
    <button type="submit" class="px-5 py-2.5 bg-emerald-600 text-white font-semibold text-sm rounded-xl hover:bg-emerald-700 transition-colors">Cari</button>
</form>

<div class="relative border-l-2 border-emerald-100 dark:border-slate-700 ml-4 md:ml-6 mt-10 space-y-8">
    @foreach($records ?? [] as $rec)
    <div class="relative pl-8 md:pl-10">
        <!-- Timeline Dot -->
        <div class="absolute -left-[9px] top-4 w-4 h-4 bg-emerald-400 rounded-full border-4 border-white dark:border-slate-900 shadow"></div>

        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm flex flex-col md:flex-row justify-between gap-6 hover:shadow-md hover:border-emerald-200 dark:hover:border-emerald-700 transition-all group">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-rose-50 dark:bg-rose-900/30 text-rose-500 dark:text-rose-400 rounded-xl flex items-center justify-center text-xl shrink-0 group-hover:scale-110 transition-transform"><i class="fa-solid fa-heart-pulse"></i></div>
                <div class="space-y-1">
                    <div class="flex items-center gap-2 flex-wrap mb-1">
                        <span class="font-bold text-slate-800 dark:text-slate-100 text-base">{{ $rec->pet->pet_name ?? '—' }} <span class="text-xs font-normal text-slate-400 dark:text-slate-500">({{ $rec->pet->breed ?? '-' }})</span></span>
                        <span class="text-slate-300 dark:text-slate-600">•</span>
                        <span class="text-xs text-slate-400 font-mono bg-slate-100 dark:bg-slate-700 dark:text-slate-400 px-2 py-0.5 rounded">RM-{{ sprintf('%04d', $rec->id) }}</span>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1.5"><i class="fa-solid fa-user-doctor text-emerald-600 dark:text-emerald-400"></i> Dr. {{ $rec->veterinarian_name ?? 'Pemeriksa' }}</p>
                    <div class="pt-3 text-sm text-slate-600 dark:text-slate-300 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-xl border border-slate-100 dark:border-slate-700">
                            <p class="text-xs text-slate-400 dark:text-slate-500 uppercase font-semibold mb-1">Diagnosa / Keluhan</p>
                            <p class="font-medium text-slate-800 dark:text-slate-100">{{ $rec->diagnosis ?? $rec->complaint }}</p>
                        </div>
                        <div class="bg-emerald-50/50 dark:bg-emerald-900/20 p-3 rounded-xl border border-emerald-100/50 dark:border-emerald-800/50">
                            <p class="text-xs text-emerald-600 dark:text-emerald-400 uppercase font-semibold mb-1">Tindakan Medis</p>
                            <p class="font-medium text-slate-800 dark:text-slate-100">{{ $rec->treatment ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-left md:text-right flex flex-row md:flex-col justify-between items-center md:items-end shrink-0 border-t dark:border-slate-700 md:border-t-0 pt-4 md:pt-0 border-slate-100">
                <span class="text-slate-500 dark:text-slate-400 text-xs font-medium flex items-center gap-1.5"><i class="fa-regular fa-calendar"></i> {{ \Carbon\Carbon::parse($rec->visit_date ?? $rec->examination_date ?? $rec->created_at)->format('d M Y') }}</span>
                @php
                    $status = 'Selesai';
                    $color = 'emerald';
                    if ($rec->treatment && str_contains(strtolower($rec->treatment), 'inap')) { $status = 'Rawat Inap'; $color = 'amber'; }
                    if ($rec->treatment && str_contains(strtolower($rec->treatment), 'operasi')) { $status = 'Operasi'; $color = 'rose'; }
                @endphp
                <span class="bg-{{ $color }}-100 dark:bg-{{ $color }}-900/30 text-{{ $color }}-700 dark:text-{{ $color }}-400 text-[10px] px-2.5 py-1 rounded-full font-bold mt-0 md:mt-auto uppercase tracking-wider">{{ $status }}</span>

                <div class="mt-2 flex gap-1">
                    <a href="{{ route('medical-records.edit', $rec->id) }}" class="p-1.5 text-slate-400 dark:text-slate-500 hover:text-amber-500 dark:hover:text-amber-400 transition-colors"><i class="fa-solid fa-pen-to-square"></i></a>
                    <form action="{{ route('medical-records.destroy', $rec->id) }}" method="POST" onsubmit="return confirm('Hapus rekam medis ini?')">
                        @csrf @method('DELETE')
                        <button class="p-1.5 text-slate-400 dark:text-slate-500 hover:text-rose-500 dark:hover:text-rose-400 transition-colors"><i class="fa-solid fa-trash"></i></button>
                    </form>
                </div>     
            </div>
        </div>
    </div>
    @endforeach

    @if(empty($records) || count($records)===0)
    <div class="text-center text-slate-400 dark:text-slate-500 bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-100 dark:border-slate-700 transition-colors">Belum ada rekam medis.</div>
    @endif
</div>

@endsection
