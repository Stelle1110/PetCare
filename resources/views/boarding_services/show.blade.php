@extends('layouts.tailwind')

@section('page-title','Detail Penitipan')
@section('content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 max-w-2xl">
    <h3 class="text-lg font-bold text-slate-800 mb-4">Detail Penitipan</h3>

    <div class="space-y-2 text-sm text-slate-700">
        <div><strong>Hewan:</strong> {{ $service->pet?->pet_name ?? '-' }}</div>
        <div><strong>Check-in:</strong> {{ $service->check_in_date }}</div>
        <div><strong>Check-out:</strong> {{ $service->check_out_date }}</div>
        <div><strong>Biaya:</strong> {{ $service->boarding_fee }}</div>
        <div><strong>Status:</strong> {{ $service->status }}</div>
        <div><strong>Catatan:</strong> {{ $service->notes }}</div>
    </div>

    <div class="mt-4">
        <a href="{{ route('boarding-services.index') }}" class="px-4 py-2 bg-gray-100 rounded">Kembali</a>
    </div>
</div>
@endsection

