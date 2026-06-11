@extends('layouts.tailwind')

@section('page-title', 'Selamat Datang Kembali!')
@section('page-subtitle', 'Berikut rangkuman aktivitas klinik & hotel hari ini.')

@section('content')
<div class="p-8 space-y-8">
    <div class="relative bg-emerald-500 rounded-3xl p-6 md:p-8 text-white shadow-lg shadow-emerald-500/20 overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-xl"></div>
        <div class="absolute right-1/3 -bottom-10 w-32 h-32 bg-yellow-300/20 rounded-full blur-lg"></div>

        <div class="space-y-2 max-w-xl z-10 text-center md:text-left">
            <span class="bg-amber-400 text-slate-900 font-bold text-xs uppercase tracking-wider px-3 py-1 rounded-full shadow-sm">UMKM Upgrade 2026</span>
            <h3 class="text-2xl md:text-3xl font-bold pt-2">PetCare Management System</h3>
            <p class="text-emerald-50 text-sm md:text-base opacity-90">Pantau kesehatan pasien bulu, atur jadwal check-up dokter, dan kelola slot penginapan hewan peliharaan dalam satu dashboard terintegrasi secara praktis.</p>
        </div>

        <div class="w-48 h-36 md:w-64 md:h-40 shrink-0 relative z-10">
            <img src="https://images.unsplash.com/photo-1543466835-00a7907e9de1?w=400&auto=format&fit=crop&q=80" alt="Dog Mascot" class="w-full h-full object-cover rounded-2xl shadow-xl border-4 border-white/20 transform rotate-2 hover:rotate-0 transition-transform duration-300">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4 hover:shadow-md transition-shadow cursor-pointer" onclick="window.location='{{ route('owners.index') }}'">
            <div class="w-12 h-12 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-circle-user"></i></div>
            <div>
                <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">Total User</p>
                <h4 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $totalUsers ?? 1 }}</h4>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4 hover:shadow-md transition-shadow cursor-pointer" onclick="window.location='{{ route('owners.index') }}'">
            <div class="w-12 h-12 bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-address-book"></i></div>
            <div>
                <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">Pemilik</p>
                <h4 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $totalOwners ?? 0 }}</h4>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4 hover:shadow-md transition-shadow cursor-pointer" onclick="window.location='{{ route('pets.index') }}'">
            <div class="w-12 h-12 bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-cat"></i></div>
            <div>
                <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">Total Hewan</p>
                <h4 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $totalPets ?? 0 }}</h4>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4 hover:shadow-md transition-shadow cursor-pointer" onclick="window.location='{{ route('medical-records.index') }}'">
            <div class="w-12 h-12 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-heart-pulse"></i></div>
            <div>
                <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">Rekam Medis</p>
                <h4 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $totalMedicalRecords ?? 0 }}</h4>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 flex items-center gap-4 hover:shadow-md transition-shadow cursor-pointer" onclick="window.location='{{ route('boarding-services.index') }}'">
            <div class="w-12 h-12 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-house-chimney-window"></i></div>
            <div>
                <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">Check-In</p>
                <h4 class="text-2xl font-bold text-slate-800 dark:text-slate-100">{{ $totalBoarding ?? 0 }} <span class="text-xs font-normal text-slate-400">Kandang</span></h4>
            </div>
        </div>
    </div>

    {{-- 🎂 FITUR UNIK: PET BIRTHDAY REMINDER --}}
    @if(isset($birthdayPets) && $birthdayPets->count() > 0)
    <div class="relative bg-gradient-to-r from-pink-500 via-rose-500 to-amber-500 rounded-3xl p-6 text-white shadow-lg overflow-hidden">
        <div class="absolute top-2 left-8 text-3xl animate-bounce" style="animation-delay:0s">🎉</div>
        <div class="absolute top-4 left-24 text-2xl animate-bounce" style="animation-delay:0.3s">🎂</div>
        <div class="absolute top-1 right-32 text-3xl animate-bounce" style="animation-delay:0.6s">🎈</div>
        <div class="absolute top-3 right-16 text-2xl animate-bounce" style="animation-delay:0.9s">✨</div>
        <div class="absolute -right-5 -top-5 w-32 h-32 bg-white/10 rounded-full blur-xl"></div>

        <div class="relative z-10">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center text-xl backdrop-blur-sm">🎂</div>
                <div>
                    <h3 class="text-lg font-bold">Ulang Tahun Pasien Bulu! 🐾</h3>
                    <p class="text-pink-100 text-xs">Ada {{ $birthdayPets->count() }} hewan yang berulang tahun dalam 7 hari ke depan</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($birthdayPets as $bPet)
                <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-4 border border-white/20 hover:bg-white/25 transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center text-lg shrink-0">
                            @if(stripos($bPet->species, 'anjing') !== false || stripos($bPet->species, 'dog') !== false)
                                🐶
                            @elseif(stripos($bPet->species, 'kucing') !== false || stripos($bPet->species, 'cat') !== false)
                                🐱
                            @else
                                🐾
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-sm truncate">{{ $bPet->pet_name }}</p>
                            <p class="text-pink-100 text-xs">{{ $bPet->owner->owner_name ?? '-' }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            @if($bPet->days_until_birthday == 0)
                                <span class="bg-yellow-400 text-slate-900 text-[10px] font-bold px-2 py-1 rounded-full">HARI INI! 🎉</span>
                            @else
                                <span class="bg-white/30 text-white text-[10px] font-bold px-2 py-1 rounded-full">{{ $bPet->days_until_birthday }} hari lagi</span>
                            @endif
                            <p class="text-pink-100 text-[10px] mt-1">{{ \Carbon\Carbon::parse($bPet->birth_date)->format('d M') }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 xl:col-span-2 space-y-4">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100">Reservasi Penitipan Terbaru</h3>
                    <p class="text-xs text-slate-400">Daftar hewan peliharaan yang sedang atau akan menginap.</p>
                </div>
                <a href="{{ route('boarding-services.index') }}" class="px-4 py-2 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold rounded-xl hover:bg-orange-50 dark:hover:bg-orange-900/50 hover:text-orange-600 transition-colors">Lihat Semua</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 dark:border-slate-700 text-slate-400 text-xs font-semibold uppercase">
                            <th class="pb-3 pl-2">Pemilik & Hewan</th>
                            <th class="pb-3">Jenis/Ras</th>
                            <th class="pb-3">Check-In</th>
                            <th class="pb-3">Check-Out</th>
                            <th class="pb-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-50 dark:divide-slate-700/50">
                        @forelse($latestBoardings ?? [] as $boarding)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-700/50 transition-colors">
                            <td class="py-3.5 pl-2 flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-slate-100 overflow-hidden shrink-0 flex items-center justify-center text-slate-400">
                                    <i class="fa-solid fa-paw"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-700 dark:text-slate-200">{{ $boarding->pet->pet_name ?? '-' }}</p>
                                    <p class="text-xs text-slate-400">Owner: {{ $boarding->pet->owner->owner_name ?? '-' }}</p>
                                </div>
                            </td>
                            <td class="py-3.5 text-slate-600 dark:text-slate-300 font-medium">{{ $boarding->pet->species ?? '-' }} / {{ $boarding->pet->breed ?? '-' }}</td>
                            <td class="py-3.5 text-slate-500 dark:text-slate-400 font-light">{{ \Carbon\Carbon::parse($boarding->check_in_date)->format('d M Y') }}</td>
                            <td class="py-3.5 text-slate-500 dark:text-slate-400 font-light">{{ \Carbon\Carbon::parse($boarding->check_out_date)->format('d M Y') }}</td>
                            <td class="py-3.5 text-center">
                                @php
                                    $s = strtolower($boarding->status ?? '');
                                    $statusClass = match(true) {
                                        str_contains($s, 'checked in') || str_contains($s, 'active') => 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400',
                                        str_contains($s, 'booked') => 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400',
                                        str_contains($s, 'checked out') || str_contains($s, 'selesai') => 'bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400',
                                        str_contains($s, 'cancelled') => 'bg-rose-100 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400',
                                        default => 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400',
                                    };
                                @endphp
                                <span class="{{ $statusClass }} text-xs px-2.5 py-1 rounded-full font-semibold">{{ $boarding->status ?? 'Active' }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-slate-400">Belum ada data reservasi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 space-y-4 flex flex-col justify-between">
            <div>
                <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100">Pasien Terlucu Bulan Ini</h3>
                <p class="text-xs text-slate-400">Koleksi foto hewan peliharaan dari galeri rekam medis.</p>
            </div>

            <div class="relative group rounded-xl overflow-hidden shadow-inner bg-slate-100 dark:bg-slate-700 h-48">
                <img src="https://images.unsplash.com/photo-1573865526739-10659fec78a5?w=500&auto=format&fit=crop&q=80" alt="Cute Cat" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent p-4 flex flex-col justify-end text-white">
                    <span class="bg-amber-400 text-slate-900 font-bold text-[10px] uppercase px-2 py-0.5 rounded w-max mb-1">Pasien Rawat Jalan</span>
                    <p class="font-bold text-sm">Oyen (Kucing Kampung)</p>
                    <p class="text-[11px] text-slate-300">Sembuh total dari flu kucing berat</p>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-2">
                <a href="{{ route('pets.index') }}"><img src="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=150&auto=format&fit=crop&q=80" class="h-14 w-full object-cover rounded-lg cursor-pointer hover:opacity-80 transition-opacity" alt="pet"></a>
                <a href="{{ route('pets.index') }}"><img src="https://images.unsplash.com/photo-1552053831-71594a27632d?w=150&auto=format&fit=crop&q=80" class="h-14 w-full object-cover rounded-lg cursor-pointer hover:opacity-80 transition-opacity" alt="pet"></a>
                <a href="{{ route('pets.index') }}"><img src="https://images.unsplash.com/photo-1444212477490-ca407925329e?w=150&auto=format&fit=crop&q=80" class="h-14 w-full object-cover rounded-lg cursor-pointer hover:opacity-80 transition-opacity" alt="pet"></a>
            </div>

            <a href="{{ route('pets.index') }}" class="block w-full text-center py-2.5 bg-slate-50 dark:bg-slate-700 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 hover:text-emerald-600 dark:hover:text-emerald-400 text-slate-500 dark:text-slate-400 text-xs font-semibold rounded-xl transition-colors border border-slate-100 dark:border-slate-600">
                <i class="fa-solid fa-paw mr-1"></i> Lihat Semua Pasien Bulu
            </a>
        </div>
    </div>

</div>
@endsection
