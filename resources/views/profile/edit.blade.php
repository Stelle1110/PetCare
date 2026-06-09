@extends('layouts.tailwind')

@section('page-title', 'Pengaturan Profil Admin')
@section('page-subtitle', 'Kelola informasi pribadi, keamanan, dan preferensi sistem Anda.')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Kolom Kiri: Foto & Info Singkat -->
    <div class="space-y-6">
        <div class="bg-white dark:bg-slate-800 p-6 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm flex flex-col items-center text-center transition-colors duration-300">
            <div class="relative w-32 h-32 mb-4 group">
                <div class="absolute inset-0 bg-emerald-500 rounded-full blur-md opacity-20 group-hover:opacity-40 transition-opacity"></div>
                @if(isset($user->profile_photo) && $user->profile_photo)
                    <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profile" class="relative w-32 h-32 rounded-full object-cover border-4 border-white dark:border-slate-800 shadow-md">
                @else
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=200&auto=format&fit=crop&q=80" alt="Profile" class="relative w-32 h-32 rounded-full object-cover border-4 border-white dark:border-slate-800 shadow-md">
                @endif
                <button onclick="document.getElementById('photo-upload').click()" class="absolute bottom-0 right-2 w-8 h-8 bg-amber-400 text-slate-900 rounded-full flex items-center justify-center shadow-lg hover:bg-amber-500 transition-colors border-2 border-white dark:border-slate-800 cursor-pointer">
                    <i class="fa-solid fa-camera text-xs"></i>
                </button>
            </div>
            
            <h3 class="text-xl font-bold text-slate-800 dark:text-slate-100">{{ $user->name ?? 'Habib Admin' }}</h3>
            <p class="text-sm text-emerald-600 dark:text-emerald-400 font-medium mb-1">{{ $user->role ?? 'Administrator Utama' }}</p>
            <p class="text-xs text-slate-400 mb-6">Bergabung sejak Jan 2026</p>

            <form id="photo-form" action="{{ route('profile.photo') }}" method="POST" enctype="multipart/form-data" class="hidden">
                @csrf
                <input type="file" id="photo-upload" name="profile_photo" accept="image/*" onchange="document.getElementById('photo-form').submit()">
            </form>

            <div class="w-full pt-6 border-t border-slate-100 dark:border-slate-700 space-y-3 text-left text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-400">Total Aktivitas</span>
                    <span class="font-semibold text-slate-700 dark:text-slate-200">1,240</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Sesi Terakhir</span>
                    <span class="font-semibold text-slate-700 dark:text-slate-200">Hari ini, 08:30</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Status Keamanan</span>
                    <span class="font-semibold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/30 px-2 py-0.5 rounded">Optimal</span>
                </div>
            </div>
        </div>

        <!-- Tambahan Fitur: Pengaturan Cepat -->
        <div class="bg-white dark:bg-slate-800 p-6 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm space-y-4 transition-colors duration-300">
            <h4 class="font-bold text-slate-800 dark:text-slate-100 mb-2">Preferensi Sistem</h4>
            
            <label class="flex items-center justify-between cursor-pointer group">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-blue-50 text-blue-500 rounded-lg flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <span class="text-sm font-medium text-slate-700">Notifikasi Email</span>
                </div>
                <div class="relative">
                    <input type="checkbox" class="sr-only peer" checked>
                    <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-500"></div>
                </div>
            </label>

            <label class="flex items-center justify-between cursor-pointer group">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-purple-50 text-purple-500 rounded-lg flex items-center justify-center group-hover:bg-purple-100 transition-colors">
                        <i class="fa-solid fa-moon"></i>
                    </div>
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Mode Gelap</span>
                </div>
                <div class="relative">
                    <input type="checkbox" id="dark-mode-toggle" class="sr-only peer">
                    <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-500"></div>
                </div>
            </label>
        </div>
    </div>

    <!-- Kolom Kanan: Form Edit -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Form Informasi Pribadi -->
        <div class="bg-white dark:bg-slate-800 p-6 md:p-8 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm transition-colors duration-300">
            <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-1">Informasi Pribadi</h3>
            <p class="text-sm text-slate-400 mb-6">Perbarui data diri dan alamat email Anda.</p>

            <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-slate-500 uppercase">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ $user->name ?? '' }}" required class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all dark:text-white">
                    </div>
                    
                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-slate-500 uppercase">Alamat Email</label>
                        <input type="email" name="email" value="{{ $user->email ?? '' }}" required class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all dark:text-white">
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-slate-500 uppercase">Nomor Telepon</label>
                        <input type="text" name="phone" value="{{ $user->phone ?? '08123456789' }}" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all dark:text-white">
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-slate-500 uppercase">Jabatan / Role</label>
                        <input type="text" value="{{ $user->role ?? 'Administrator' }}" readonly class="w-full px-4 py-2.5 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-500 cursor-not-allowed">
                    </div>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-amber-400 hover:bg-amber-500 text-slate-900 font-semibold text-sm rounded-xl shadow-md shadow-amber-500/20 transition-all">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Form Ubah Password -->
        <div class="bg-white dark:bg-slate-800 p-6 md:p-8 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm transition-colors duration-300">
            <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-1">Keamanan Akun</h3>
            <p class="text-sm text-slate-400 mb-6">Pastikan akun Anda menggunakan kata sandi yang panjang dan acak.</p>

            <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
                @csrf
                <div class="space-y-2">
                    <label class="text-xs font-semibold text-slate-500 uppercase">Password Saat Ini</label>
                    <input type="password" name="current_password" placeholder="••••••••" class="w-full md:w-2/3 px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all dark:text-white">
                </div>
                
                <div class="space-y-2">
                    <label class="text-xs font-semibold text-slate-500 uppercase">Password Baru</label>
                    <input type="password" name="password" placeholder="••••••••" class="w-full md:w-2/3 px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all dark:text-white">
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-semibold text-slate-500 uppercase">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" placeholder="••••••••" class="w-full md:w-2/3 px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all dark:text-white">
                </div>

                <div class="pt-4">
                    <button type="submit" class="px-6 py-2.5 bg-slate-800 dark:bg-slate-700 hover:bg-slate-900 dark:hover:bg-slate-600 text-white font-semibold text-sm rounded-xl shadow-md transition-all">
                        Perbarui Password
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggle = document.getElementById('dark-mode-toggle');
        
        // Set initial state based on class in HTML
        if (document.documentElement.classList.contains('dark')) {
            toggle.checked = true;
        }

        toggle.addEventListener('change', function() {
            if (this.checked) {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            }
        });
    });
</script>
@endsection