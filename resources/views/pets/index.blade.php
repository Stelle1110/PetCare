@extends('layouts.tailwind')

@section('page-title','Data Hewan (Pets)')
@section('content')
<div class="relative bg-gradient-to-r from-teal-500 to-emerald-500 rounded-3xl p-6 md:p-8 text-white shadow-lg shadow-emerald-500/10 overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6 mb-6">
    <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-xl"></div>
    <div class="absolute right-1/3 -bottom-10 w-32 h-32 bg-amber-300/20 rounded-full blur-lg"></div>

    <div class="space-y-2 max-w-xl z-10 text-center md:text-left">
        <span class="bg-amber-400 text-slate-900 font-bold text-xs uppercase tracking-wider px-3 py-1 rounded-full shadow-sm">Pasien Bulu</span>
        <h3 class="text-2xl md:text-3xl font-bold pt-2">Registrasi Hewan Peliharaan</h3>
        <p class="text-emerald-50 text-sm md:text-base opacity-90">Daftar pasien bulu yang terdaftar di sistem PetCare. Pantau riwayat dan profil mereka.</p>
        <div class="pt-4 flex justify-center md:justify-start">
            <a href="{{ route('pets.create') }}" class="px-5 py-2.5 bg-white text-emerald-600 hover:bg-slate-50 font-bold text-sm rounded-xl shadow-md transition-all flex items-center gap-2">
                <i class="fa-solid fa-paw"></i> Daftarkan Hewan Baru
            </a>
        </div>
    </div>

    <div class="w-48 h-36 md:w-64 md:h-40 shrink-0 relative z-10">
        <img src="https://images.unsplash.com/photo-1583337130417-3346a1be7dee?w=400&auto=format&fit=crop&q=80" alt="Cute Pet" class="w-full h-full object-cover rounded-2xl shadow-xl border-4 border-white/20 transform rotate-2 hover:rotate-0 transition-transform duration-300">
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
    <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4 transition-colors">
        <div class="w-12 h-12 bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-cat"></i></div>
        <div>
            <p class="text-xs text-slate-400 dark:text-slate-500 font-medium uppercase tracking-wider">Total Hewan</p>
            <h4 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $totalPets ?? 0 }}</h4>
        </div>
    </div>
    <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4 transition-colors">
        <div class="w-12 h-12 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-dog"></i></div>
        <div>
            <p class="text-xs text-slate-400 dark:text-slate-500 font-medium uppercase tracking-wider">Anjing Terdaftar</p>
            <h4 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $dogsCount ?? 0 }}</h4>
        </div>
    </div>
    <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4 transition-colors">
        <div class="w-12 h-12 bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-paw"></i></div>
        <div>
            <p class="text-xs text-slate-400 dark:text-slate-500 font-medium uppercase tracking-wider">Kucing Terdaftar</p>
            <h4 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $catsCount ?? 0 }}</h4>
        </div>
    </div>
</div>

<form action="{{ route('pets.index') }}" method="GET" class="flex items-center gap-4 bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm mt-6 transition-colors">
    <div class="relative flex-1">
        <i class="fa-solid fa-magnifying-glass absolute left-4 top-3.5 text-slate-400 text-sm"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama hewan, spesies, atau nama pemilik..." class="w-full pl-11 pr-4 py-2.5 bg-slate-50 dark:bg-slate-900 dark:text-slate-200 dark:placeholder-slate-500 border border-slate-200 dark:border-slate-600 rounded-xl text-sm focus:outline-none focus:border-emerald-500 transition-colors">
    </div>
    <button type="submit" class="px-5 py-2.5 bg-emerald-600 text-white font-semibold text-sm rounded-xl hover:bg-emerald-700 transition-colors">Cari</button>
</form>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
    @foreach($pets ?? [] as $pet)
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden hover:shadow-md transition-all group">
        <div class="h-40 bg-slate-100 dark:bg-slate-700 relative overflow-hidden">
            @php
                $imgSrc = 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=400&auto=format&fit=crop&q=80';
                if(stripos($pet->species, 'anjing') !== false || stripos($pet->species, 'dog') !== false) {
                    $imgSrc = 'https://images.unsplash.com/photo-1543466835-00a7907e9de1?w=400&auto=format&fit=crop&q=80';
                }
                $displaySrc = $pet->photo ? asset('storage/' . $pet->photo) : $imgSrc;
            @endphp
            <img src="{{ $displaySrc }}" alt="{{ $pet->pet_name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <span class="absolute top-3 right-3 bg-amber-400 text-slate-900 font-bold text-[10px] px-2.5 py-1 rounded-full uppercase tracking-wider shadow-sm">{{ $pet->species ?? 'Unknown' }}</span>
        </div>
        <div class="p-5 space-y-3">
            <div class="flex justify-between items-start">
                <div>
                    <h4 class="text-lg font-bold text-slate-800 dark:text-slate-100">{{ $pet->pet_name }}</h4>
                    <p class="text-xs text-slate-400 dark:text-slate-500 font-medium">Ras: {{ $pet->breed ?? '-' }}</p>
                </div>
                <div class="bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 px-2 py-1 rounded-lg text-xs font-bold text-center" title="Riwayat Medis">
                    {{ $pet->medical_records_count ?? 0 }} <i class="fa-solid fa-heart-pulse ml-0.5"></i>
                </div>
            </div>
            <div class="border-t border-slate-50 dark:border-slate-700 pt-3 pb-1 text-xs space-y-1.5 text-slate-500 dark:text-slate-400">
                <p class="flex items-center gap-2"><i class="fa-solid fa-user text-slate-400 dark:text-slate-500 w-3"></i> <span>Owner: <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $pet->owner->owner_name ?? '-' }}</span></span></p>
                <p class="flex items-center gap-2"><i class="fa-solid fa-calendar-days text-slate-400 dark:text-slate-500 w-3"></i> <span>Tgl Lahir: {{ $pet->birth_date ?? '-' }}</span></p>
            </div>
            <div class="flex gap-2 pt-2">
                <a href="{{ route('pets.show', $pet->id) }}" class="flex-1 text-center py-2 bg-slate-100 dark:bg-slate-700 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 hover:text-emerald-600 dark:hover:text-emerald-400 text-slate-600 dark:text-slate-300 text-xs font-semibold rounded-xl transition-colors">Detail Pasien</a>
                <form action="{{ route('pets.destroy', $pet->id) }}" method="POST" onsubmit="return confirm('Hapus data hewan ini?')">
                    @csrf @method('DELETE')
                    <button class="p-2 bg-rose-50 dark:bg-rose-900/30 text-rose-500 dark:text-rose-400 hover:bg-rose-100 dark:hover:bg-rose-900/50 rounded-xl transition-colors"><i class="fa-solid fa-trash-can text-sm"></i></button>
                </form>
            </div>
        </div>
    </div>
    @endforeach

    @if(empty($pets) || count($pets)===0)
    <div class="col-span-full text-center text-slate-400 dark:text-slate-500 bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-100 dark:border-slate-700 transition-colors">Belum ada data hewan.</div>
    @endif

</div>

@endsection
