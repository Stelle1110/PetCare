@extends('layouts.tailwind')

@section('page-title','Tambah Pemilik')
@section('content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 max-w-2xl">
    <form action="{{ route('owners.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-slate-700">Nama Pemilik</label>
            <input type="text" name="owner_name" class="mt-1 block w-full rounded border-gray-200">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Telepon</label>
            <input type="text" name="phone" class="mt-1 block w-full rounded border-gray-200">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Email</label>
            <input type="email" name="email" class="mt-1 block w-full rounded border-gray-200">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Alamat</label>
            <textarea name="address" class="mt-1 block w-full rounded border-gray-200"></textarea>
        </div>

        <div class="flex gap-2">
            <button class="px-4 py-2 bg-emerald-600 text-white rounded">Simpan</button>
            <a href="{{ route('owners.index') }}" class="px-4 py-2 bg-gray-100 rounded">Batal</a>
        </div>
    </form>
</div>
@endsection