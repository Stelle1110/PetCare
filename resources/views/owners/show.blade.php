@extends('layouts.tailwind')

@section('page-title','Detail Pemilik')
@section('content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 max-w-xl">
    <div class="space-y-2">
        <p><strong>Nama:</strong> {{ $owner->owner_name }}</p>
        <p><strong>Telepon:</strong> {{ $owner->phone }}</p>
        <p><strong>Email:</strong> {{ $owner->email }}</p>
        <p><strong>Alamat:</strong> {{ $owner->address }}</p>
    </div>

    <a href="{{ route('owners.index') }}" class="inline-block mt-4 px-3 py-2 bg-gray-100 rounded">Kembali</a>
</div>
@endsection