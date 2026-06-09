@extends('layouts.tailwind')

@section('page-title','Detail Hewan')
@section('content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 max-w-xl">
	<div class="space-y-2">
		<p><strong>Nama:</strong> {{ $pet->pet_name }}</p>
		<p><strong>Pemilik:</strong> {{ $pet->owner?->owner_name }}</p>
		<p><strong>Spesies:</strong> {{ $pet->species }}</p>
		<p><strong>Breed:</strong> {{ $pet->breed }}</p>
		<p><strong>Jenis Kelamin:</strong> {{ $pet->gender }}</p>
		<p><strong>Tanggal Lahir:</strong> {{ $pet->birth_date }}</p>
	</div>

	<a href="{{ route('pets.index') }}" class="inline-block mt-4 px-3 py-2 bg-gray-100 rounded">Kembali</a>
</div>
@endsection

