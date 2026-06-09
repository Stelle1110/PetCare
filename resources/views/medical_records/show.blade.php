@extends('layouts.tailwind')

@section('page-title','Detail Rekam Medis')
@section('content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 max-w-xl">
	<div class="space-y-2">
		<p><strong>Hewan:</strong> {{ $record->pet?->pet_name }}</p>
		<p><strong>Tanggal Pemeriksaan:</strong> {{ $record->examination_date }}</p>
		<p><strong>Diagnosis:</strong> {{ $record->diagnosis }}</p>
		<p><strong>Treatment:</strong> {{ $record->treatment }}</p>
		<p><strong>Catatan:</strong> {{ $record->notes }}</p>
	</div>

	<a href="{{ route('medical-records.index') }}" class="inline-block mt-4 px-3 py-2 bg-gray-100 rounded">Kembali</a>
</div>
@endsection

