@extends('layouts.tailwind')

@section('page-title','Tambah Pemilik Baru')
@section('page-subtitle', 'Daftarkan informasi kontak pemilik hewan peliharaan.')

@section('content')
<div class="bg-white dark:bg-slate-800 p-8 md:p-10 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm max-w-3xl mx-auto transition-colors duration-300">
    <div class="mb-8 flex items-center gap-4 border-b border-slate-100 dark:border-slate-700 pb-6">
        <div class="w-12 h-12 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-xl flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-user-plus"></i>
        </div>
        <div>
            <h3 class="text-xl font-bold text-slate-800 dark:text-slate-100">Form Registrasi Pemilik</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Lengkapi data diri pemilik dengan benar.</p>
        </div>
    </div>

    <form action="{{ route('owners.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="space-y-2">
            <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Lengkap Pemilik <span class="text-rose-500">*</span></label>
            <input type="text" name="owner_name" required placeholder="Contoh: Budi Santoso" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all dark:text-white placeholder-slate-400">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Nomor Telepon / WhatsApp <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <input type="text" name="phone" required placeholder="081234567890" class="w-full pl-10 pr-4 py-3 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all dark:text-white placeholder-slate-400">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Alamat Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-regular fa-envelope"></i>
                    </div>
                    <input type="email" name="email" placeholder="email@contoh.com" class="w-full pl-10 pr-4 py-3 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all dark:text-white placeholder-slate-400">
                </div>
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Alamat Lengkap <span class="text-rose-500">*</span></label>
            <textarea name="address" required rows="3" placeholder="Masukkan alamat lengkap rumah..." class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all dark:text-white placeholder-slate-400 resize-none"></textarea>
        </div>

        <div class="pt-6 mt-8 border-t border-slate-100 dark:border-slate-700 flex items-center justify-end gap-3">
            <a href="{{ route('owners.index') }}" class="px-6 py-2.5 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 font-semibold text-sm rounded-xl transition-colors">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-xl shadow-md shadow-emerald-500/20 transition-all flex items-center gap-2">
                <i class="fa-solid fa-save"></i> Simpan Data Pemilik
            </button>
        </div>
    </form>
</div>
@endsection