<?php

namespace App\Http\Controllers;

use App\Models\PetOwner;
use Illuminate\Http\Request;

class PetOwnerController extends Controller
{
    public function index(Request $request)
    {
        $query = PetOwner::withCount('pets');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('owner_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $owners = $query->get();
        $totalOwners = PetOwner::count();
        $activeThisMonth = PetOwner::whereMonth('created_at', now()->month)->count();

        return view('owners.index', compact('owners', 'totalOwners', 'activeThisMonth'));
    }

    public function create()
    {
        return view('owners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'owner_name' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ]);

        PetOwner::create($request->all());

        return redirect()->route('owners.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $owner = PetOwner::with(['pets.medicalRecords', 'pets.boardingServices'])->findOrFail($id);

        return view('owners.show', compact('owner'));
    }

    public function edit(string $id)
    {
        $owner = PetOwner::findOrFail($id);

        return view('owners.edit', compact('owner'));
    }

    public function update(Request $request, string $id)
    {
        $owner = PetOwner::findOrFail($id);

        $owner->update($request->all());

        return redirect()->route('owners.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $owner = PetOwner::findOrFail($id);

        $owner->delete();

        return redirect()->route('owners.index')
            ->with('success', 'Data berhasil dihapus');
    }
}