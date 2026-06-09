@extends('layouts.tailwind')

@section('page-title','Edit Penitipan')
@section('content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 max-w-2xl">
	<form action="{{ route('boarding-services.update', $service->id) }}" method="POST" class="space-y-4">
		@csrf
		@method('PUT')

		<div>
			<label class="block text-sm font-medium text-slate-700">Hewan</label>
			<select name="pet_id" class="mt-1 block w-full rounded border-gray-200">
				@foreach($pets as $pet)
					<option value="{{ $pet->id }}" {{ $service->pet_id == $pet->id ? 'selected' : '' }}>{{ $pet->pet_name }}</option>
				@endforeach
			</select>
		</div>

		<div class="grid grid-cols-2 gap-4">
			<div>
				<label class="block text-sm font-medium text-slate-700">Check-in</label>
				<input type="date" name="check_in_date" class="mt-1 block w-full rounded border-gray-200" value="{{ $service->check_in_date }}">
			</div>
			<div>
				<label class="block text-sm font-medium text-slate-700">Check-out</label>
				<input type="date" name="check_out_date" class="mt-1 block w-full rounded border-gray-200" value="{{ $service->check_out_date }}">
			</div>
		</div>

		<div class="grid grid-cols-2 gap-4">
			<div>
				<label class="block text-sm font-medium text-slate-700">Biaya</label>
				<input type="number" name="boarding_fee" class="mt-1 block w-full rounded border-gray-200" step="0.01" value="{{ $service->boarding_fee }}">
			</div>
			<div>
				<label class="block text-sm font-medium text-slate-700">Status</label>
				<select name="status" class="mt-1 block w-full rounded border-gray-200">
					<option value="Pending" {{ $service->status == 'Pending' ? 'selected' : '' }}>Pending</option>
					<option value="Checked-in" {{ $service->status == 'Checked-in' ? 'selected' : '' }}>Checked-in</option>
					<option value="Completed" {{ $service->status == 'Completed' ? 'selected' : '' }}>Completed</option>
				</select>
			</div>
		</div>

		<div>
			<label class="block text-sm font-medium text-slate-700">Catatan</label>
			<textarea name="notes" class="mt-1 block w-full rounded border-gray-200">{{ $service->notes }}</textarea>
		</div>

		<div class="flex gap-2">
			<button class="px-4 py-2 bg-emerald-600 text-white rounded">Update</button>
			<a href="{{ route('boarding-services.index') }}" class="px-4 py-2 bg-gray-100 rounded">Batal</a>
		</div>
	</form>
</div>
@endsection

