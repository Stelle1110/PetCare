<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Pet;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function index(Request $request)
    {
        $query = MedicalRecord::with('pet.owner');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('veterinarian_name', 'like', "%{$search}%")
                  ->orWhere('diagnosis', 'like', "%{$search}%")
                  ->orWhere('treatment', 'like', "%{$search}%")
                  ->orWhereHas('pet', function($q2) use ($search) {
                      $q2->where('pet_name', 'like', "%{$search}%");
                  });
            });
        }

        $records = $query->orderByRaw('COALESCE(visit_date, examination_date, created_at) DESC')->get();
        $totalRecords = MedicalRecord::count();
        $thisMonthRecords = MedicalRecord::whereMonth('created_at', now()->month)->count();

        return view('medical_records.index', compact('records', 'totalRecords', 'thisMonthRecords'));
    }

    public function create()
    {
        $pets = Pet::all();

        return view('medical_records.create', compact('pets'));
    }

    public function store(Request $request)
    {
        MedicalRecord::create($request->all());

        return redirect()->route('medical-records.index');
    }

    public function show(string $id)
    {
        $record = MedicalRecord::with('pet.owner')->findOrFail($id);

        return view('medical_records.show', compact('record'));
    }

    public function edit(string $id)
    {
        $record = MedicalRecord::findOrFail($id);
        $pets = Pet::all();

        return view('medical_records.edit', compact('record','pets'));
    }

    public function update(Request $request, string $id)
    {
        MedicalRecord::findOrFail($id)->update($request->all());

        return redirect()->route('medical-records.index');
    }

    public function destroy(string $id)
    {
        MedicalRecord::destroy($id);

        return redirect()->route('medical-records.index');
    }
}