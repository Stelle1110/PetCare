@extends('layouts.tailwind')

@section('page-title','Edit Pemilik')
@section('content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 max-w-2xl">
    <form action="{{ route('owners.update', $owner->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-slate-700">Nama Pemilik</label>
            <input type="text" name="owner_name" class="mt-1 block w-full rounded border-gray-200" value="{{ $owner->owner_name }}">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Telepon</label>
            <input type="text" name="phone" class="mt-1 block w-full rounded border-gray-200" value="{{ $owner->phone }}">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Email</label>
            <input type="email" name="email" class="mt-1 block w-full rounded border-gray-200" value="{{ $owner->email }}">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Alamat</label>
            <textarea name="address" class="mt-1 block w-full rounded border-gray-200">{{ $owner->address }}</textarea>
        </div>

        <div class="flex gap-2">
            <button class="px-4 py-2 bg-emerald-600 text-white rounded">Update</button>
            <a href="{{ route('owners.index') }}" class="px-4 py-2 bg-gray-100 rounded">Batal</a>
        </div>
    </form>
</div>
@endsection