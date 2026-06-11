<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\PetOwner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PetController extends Controller
{
    public function index(Request $request)
    {
        $query = Pet::with('owner')->withCount('medicalRecords');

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
        $totalPets = Pet::count();
        $dogsCount = Pet::where('species', 'like', '%anjing%')->orWhere('species', 'like', '%dog%')->count();
        $catsCount = Pet::where('species', 'like', '%kucing%')->orWhere('species', 'like', '%cat%')->count();

        return view('pets.index', compact('pets', 'totalPets', 'dogsCount', 'catsCount'));
    }

    public function create()
    {
        $owners = PetOwner::all();
        return view('pets.create', compact('owners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'owner_id' => 'required',
            'pet_name' => 'required|string|max:255',
            'species'  => 'required|string|max:255',
            'photo'    => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ]);

        $data = $request->except(['photo', '_token']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('pets', 'public');
        }

        Pet::create($data);

        return redirect()->route('pets.index')->with('success', 'Data hewan berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $pet = Pet::with(['owner', 'medicalRecords' => function($q) {
            $q->orderBy('created_at', 'desc');
        }, 'boardingServices' => function($q) {
            $q->orderBy('check_in_date', 'desc');
        }])->findOrFail($id);

        // Calculate age
        $age = null;
        $ageYears = 0;
        $ageMonths = 0;
        if ($pet->birth_date) {
            $birthDate = \Carbon\Carbon::parse($pet->birth_date);
            $ageYears = $birthDate->diffInYears(now());
            $ageMonths = $birthDate->diffInMonths(now()) % 12;
            $age = ($ageYears > 0 ? "{$ageYears} tahun " : '') . ($ageMonths > 0 ? "{$ageMonths} bulan" : ($ageYears == 0 ? 'Kurang dari 1 bulan' : ''));
        }

        // Calculate Health Score (0-100)
        $medicalCount = $pet->medicalRecords->count();
        $boardingCount = $pet->boardingServices->count();
        $lastVisitDaysAgo = null;
        $healthScore = 50;
        $healthLabel = 'Cukup';
        $healthColor = 'amber';

        if ($medicalCount > 0) {
            $lastVisit = $pet->medicalRecords->first();
            $lastVisitDaysAgo = \Carbon\Carbon::parse($lastVisit->created_at)->diffInDays(now());

            if ($lastVisitDaysAgo <= 30) $healthScore = 90;
            elseif ($lastVisitDaysAgo <= 90) $healthScore = 75;
            elseif ($lastVisitDaysAgo <= 180) $healthScore = 60;
            else $healthScore = 45;

            $healthScore = min(100, $healthScore + min(10, $medicalCount * 2));
        }

        if ($boardingCount > 0) $healthScore = min(100, $healthScore + 5);

        if ($healthScore >= 80) { $healthLabel = 'Sangat Sehat'; $healthColor = 'emerald'; }
        elseif ($healthScore >= 60) { $healthLabel = 'Sehat'; $healthColor = 'blue'; }
        elseif ($healthScore >= 40) { $healthLabel = 'Cukup'; $healthColor = 'amber'; }
        else { $healthLabel = 'Perlu Perhatian'; $healthColor = 'rose'; }

        return view('pets.show', compact('pet', 'age', 'ageYears', 'ageMonths', 'healthScore', 'healthLabel', 'healthColor', 'lastVisitDaysAgo'));
    }

    public function edit(string $id)
    {
        $pet = Pet::findOrFail($id);
        $owners = PetOwner::all();
        return view('pets.edit', compact('pet', 'owners'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'owner_id' => 'required',
            'pet_name' => 'required|string|max:255',
            'species'  => 'required|string|max:255',
            'photo'    => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ]);

        $pet = Pet::findOrFail($id);
        $data = $request->except(['photo', '_token', '_method']);

        if ($request->hasFile('photo')) {
            if ($pet->photo) {
                Storage::disk('public')->delete($pet->photo);
            }
            $data['photo'] = $request->file('photo')->store('pets', 'public');
        }

        $pet->update($data);

        return redirect()->route('pets.index')->with('success', 'Data hewan berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $pet = Pet::findOrFail($id);

        if ($pet->photo) {
            Storage::disk('public')->delete($pet->photo);
        }

        $pet->delete();

        return redirect()->route('pets.index')->with('success', 'Data hewan berhasil dihapus!');
    }
}