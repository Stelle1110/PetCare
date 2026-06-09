@extends('layouts.tailwind')

@section('page-title','Edit Layanan Penitipan')
@section('page-subtitle', 'Perbarui data penitipan (boarding) hewan peliharaan.')

@section('content')
<div class="bg-white dark:bg-slate-800 p-8 md:p-10 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm max-w-3xl mx-auto transition-colors duration-300">
    <div class="mb-8 flex items-center gap-4 border-b border-slate-100 dark:border-slate-700 pb-6">
        <div class="w-12 h-12 bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 rounded-xl flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-pen-to-square"></i>
        </div>
        <div>
            <h3 class="text-xl font-bold text-slate-800 dark:text-slate-100">Form Edit Penitipan</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Ubah jadwal, biaya, atau status penitipan.</p>
        </div>
    </div>

    <form action="{{ route('boarding-services.update', $service) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="space-y-2">
            <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pilih Pasien Hewan <span class="text-rose-500">*</span></label>
            <div class="relative">
                <select name="pet_id" required class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all dark:text-white appearance-none cursor-pointer">
                    <option class="bg-white dark:bg-slate-800" value="">-- Pilih Hewan Peliharaan --</option>
                    @foreach($pets as $pet)
                        <option class="bg-white dark:bg-slate-800" value="{{ $pet->id }}" {{ $service->pet_id == $pet->id ? 'selected' : '' }}>
                            {{ $pet->pet_name }} ({{ $pet->species }})
                        </option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-slate-400">
                    <i class="fa-solid fa-chevron-down text-xs"></i>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal Masuk (Check In) <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-plane-arrival"></i>
                    </div>
                    <input type="date" name="check_in_date" value="{{ $service->check_in_date }}" required class="w-full pl-10 pr-4 py-3 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all dark:text-white [color-scheme:light] dark:[color-scheme:dark]">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal Keluar (Check Out)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-plane-departure"></i>
                    </div>
                    <input type="date" name="check_out_date" value="{{ $service->check_out_date }}" class="w-full pl-10 pr-4 py-3 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all dark:text-white [color-scheme:light] dark:[color-scheme:dark]">
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Biaya Penitipan (Rp)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 font-medium">
                        Rp
                    </div>
                    <input type="number" step="0.01" name="boarding_fee" value="{{ $service->boarding_fee }}" placeholder="0" class="w-full pl-12 pr-4 py-3 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all dark:text-white placeholder-slate-400">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Status <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <select name="status" required class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all dark:text-white appearance-none cursor-pointer">
                        <option class="bg-white dark:bg-slate-800" value="Booked" {{ $service->status == 'Booked' ? 'selected' : '' }}>Booked (Dipesan)</option>
                        <option class="bg-white dark:bg-slate-800" value="Checked In" {{ $service->status == 'Checked In' ? 'selected' : '' }}>Checked In (Masuk)</option>
                        <option class="bg-white dark:bg-slate-800" value="Checked Out" {{ $service->status == 'Checked Out' ? 'selected' : '' }}>Checked Out (Selesai)</option>
                        <option class="bg-white dark:bg-slate-800" value="Cancelled" {{ $service->status == 'Cancelled' ? 'selected' : '' }}>Cancelled (Batal)</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-slate-400">
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Catatan Tambahan</label>
            <textarea name="notes" rows="3" placeholder="Pesan khusus mengenai makanan, kebiasaan, dsb..." class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all dark:text-white placeholder-slate-400 resize-none">{{ $service->notes }}</textarea>
        </div>

        <div class="pt-6 mt-8 border-t border-slate-100 dark:border-slate-700 flex items-center justify-end gap-3">
            <a href="{{ route('boarding-services.index') }}" class="px-6 py-2.5 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 font-semibold text-sm rounded-xl transition-colors">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm rounded-xl shadow-md shadow-amber-500/20 transition-all flex items-center gap-2">
                <i class="fa-solid fa-save"></i> Perbarui Data
            </button>
        </div>
    </form>
</div>
@endsection
