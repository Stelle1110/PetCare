<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\PetOwner;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Pet::with('owner')->withCount('medicalRecords');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('pet_name', 'like', "%{$search}%")
                  ->orWhere('species', 'like', "%{$search}%")
                  ->orWhere('breed', 'like', "%{$search}%")
                  ->orWhereHas('owner', function($q2) use ($search) {
                      $q2->where('owner_name', 'like', "%{$search}%");
                  });
            });
        }

        $pets = $query->get();
        $totalPets = \App\Models\Pet::count();
        $dogsCount = \App\Models\Pet::where('species', 'like', '%anjing%')->orWhere('species', 'like', '%dog%')->count();
        $catsCount = \App\Models\Pet::where('species', 'like', '%kucing%')->orWhere('species', 'like', '%cat%')->count();

        return view('pets.index', compact('pets', 'totalPets', 'dogsCount', 'catsCount'));
    }
    public function create()
    {
        $owners = PetOwner::all();

        return view('pets.create', compact('owners'));
    }

    public function store(Request $request)
    {
        Pet::create($request->all());

        return redirect()->route('pets.index');
    }

    public function show(string $id)
    {
        $pet = Pet::findOrFail($id);

        return view('pets.show', compact('pet'));
    }

    public function edit(string $id)
    {
        $pet = Pet::findOrFail($id);
        $owners = PetOwner::all();

        return view('pets.edit', compact('pet','owners'));
    }

    public function update(Request $request, string $id)
    {
        Pet::findOrFail($id)->update($request->all());

        return redirect()->route('pets.index');
    }

    public function destroy(string $id)
    {
        Pet::destroy($id);

        return redirect()->route('pets.index');
    }
}