@extends('layouts.tailwind')

@section('page-title','Tambah Penitipan')
@section('content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 max-w-2xl">
	<form action="{{ route('boarding-services.store') }}" method="POST" class="space-y-4">
		@csrf

		<div>
			<label class="block text-sm font-medium text-slate-700">Hewan</label>
			<select name="pet_id" class="mt-1 block w-full rounded border-gray-200">
				@foreach($pets as $pet)
					<option value="{{ $pet->id }}">{{ $pet->pet_name }}</option>
				@endforeach
			</select>
		</div>

		<div class="grid grid-cols-2 gap-4">
			<div>
				<label class="block text-sm font-medium text-slate-700">Check-in</label>
				<input type="date" name="check_in_date" class="mt-1 block w-full rounded border-gray-200">
			</div>
			<div>
				<label class="block text-sm font-medium text-slate-700">Check-out</label>
				<input type="date" name="check_out_date" class="mt-1 block w-full rounded border-gray-200">
			</div>
		</div>

		<div class="grid grid-cols-2 gap-4">
			<div>
				<label class="block text-sm font-medium text-slate-700">Biaya</label>
				<input type="number" name="boarding_fee" class="mt-1 block w-full rounded border-gray-200" step="0.01">
			</div>
			<div>
				<label class="block text-sm font-medium text-slate-700">Status</label>
				<select name="status" class="mt-1 block w-full rounded border-gray-200">
					<option value="Pending">Pending</option>
					<option value="Checked-in">Checked-in</option>
					<option value="Completed">Completed</option>
				</select>
			</div>
		</div>

		<div>
			<label class="block text-sm font-medium text-slate-700">Catatan</label>
			<textarea name="notes" class="mt-1 block w-full rounded border-gray-200"></textarea>
		</div>

		<div class="flex gap-2">
			<button class="px-4 py-2 bg-emerald-600 text-white rounded">Simpan</button>
			<a href="{{ route('boarding-services.index') }}" class="px-4 py-2 bg-gray-100 rounded">Batal</a>
		</div>
	</form>
</div>
@endsection

