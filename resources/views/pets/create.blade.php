@extends('layouts.tailwind')

@section('page-title','Tambah Hewan')
@section('content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 max-w-2xl">
	<form action="{{ route('pets.store') }}" method="POST" class="space-y-4">
		@csrf

		<div>
			<label class="block text-sm font-medium text-slate-700">Pemilik</label>
			<select name="owner_id" class="mt-1 block w-full rounded border-gray-200">
				@foreach($owners as $owner)
					<option value="{{ $owner->id }}">{{ $owner->owner_name }}</option>
				@endforeach
			</select>
		</div>

		<div>
			<label class="block text-sm font-medium text-slate-700">Nama Hewan</label>
			<input type="text" name="pet_name" class="mt-1 block w-full rounded border-gray-200">
		</div>

		<div class="grid grid-cols-2 gap-4">
			<div>
				<label class="block text-sm font-medium text-slate-700">Spesies</label>
				<input type="text" name="species" class="mt-1 block w-full rounded border-gray-200">
			</div>
			<div>
				<label class="block text-sm font-medium text-slate-700">Breed</label>
				<input type="text" name="breed" class="mt-1 block w-full rounded border-gray-200">
			</div>
		</div>

		<div class="grid grid-cols-2 gap-4">
			<div>
				<label class="block text-sm font-medium text-slate-700">Jenis Kelamin</label>
				<select name="gender" class="mt-1 block w-full rounded border-gray-200">
					<option value="Male">Male</option>
					<option value="Female">Female</option>
				</select>
			</div>
			<div>
				<label class="block text-sm font-medium text-slate-700">Tanggal Lahir</label>
				<input type="date" name="birth_date" class="mt-1 block w-full rounded border-gray-200">
			</div>
		</div>

		<div class="flex gap-2">
			<button class="px-4 py-2 bg-emerald-600 text-white rounded">Simpan</button>
			<a href="{{ route('pets.index') }}" class="px-4 py-2 bg-gray-100 rounded">Batal</a>
		</div>
	</form>
</div>
@endsection

