@extends('layouts.tailwind')

@section('page-title','Tambah Rekam Medis')
@section('content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 max-w-2xl">
	<form action="{{ route('medical-records.store') }}" method="POST" class="space-y-4">
		@csrf

		<div>
			<label class="block text-sm font-medium text-slate-700">Hewan</label>
			<select name="pet_id" class="mt-1 block w-full rounded border-gray-200">
				@foreach($pets as $pet)
					<option value="{{ $pet->id }}">{{ $pet->pet_name }}</option>
				@endforeach
			</select>
		</div>

		<div>
			<label class="block text-sm font-medium text-slate-700">Tanggal Pemeriksaan</label>
			<input type="date" name="examination_date" class="mt-1 block w-full rounded border-gray-200">
		</div>

		<div>
			<label class="block text-sm font-medium text-slate-700">Diagnosis</label>
			<input type="text" name="diagnosis" class="mt-1 block w-full rounded border-gray-200">
		</div>

		<div>
			<label class="block text-sm font-medium text-slate-700">Tindakan / Treatment</label>
			<input type="text" name="treatment" class="mt-1 block w-full rounded border-gray-200">
		</div>

		<div>
			<label class="block text-sm font-medium text-slate-700">Catatan</label>
			<textarea name="notes" class="mt-1 block w-full rounded border-gray-200"></textarea>
		</div>

		<div class="flex gap-2">
			<button class="px-4 py-2 bg-emerald-600 text-white rounded">Simpan</button>
			<a href="{{ route('medical-records.index') }}" class="px-4 py-2 bg-gray-100 rounded">Batal</a>
		</div>
	</form>
</div>
@endsection

