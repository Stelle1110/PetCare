<?php

namespace App\Http\Controllers;

use App\Models\BoardingService;
use App\Models\Pet;
use Illuminate\Http\Request;

class BoardingServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = BoardingService::with('pet.owner');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('status', 'like', "%{$search}%")
                  ->orWhereHas('pet', function($q2) use ($search) {
                      $q2->where('pet_name', 'like', "%{$search}%");
                  });
            });
        }

        $services = $query->orderBy('check_in_date', 'desc')->get();
        $totalActive = BoardingService::where('status', '!=', 'Selesai')->count();
        $totalCompleted = BoardingService::where('status', 'Selesai')->count();

        return view('boarding_services.index', compact('services', 'totalActive', 'totalCompleted'));
    }

    public function create()
    {
        $pets = Pet::all();

        return view('boarding_services.create', compact('pets'));
    }

    public function store(Request $request)
    {
        BoardingService::create($request->all());

        return redirect()->route('boarding-services.index');
    }

    public function show(string $id)
    {
        $service = BoardingService::findOrFail($id);

        return view('boarding_services.show', compact('service'));
    }

    public function edit(string $id)
    {
        $service = BoardingService::findOrFail($id);
        $pets = Pet::all();

        return view('boarding_services.edit', compact('service','pets'));
    }

    public function update(Request $request, string $id)
    {
        BoardingService::findOrFail($id)->update($request->all());

        return redirect()->route('boarding-services.index');
    }

    public function destroy(string $id)
    {
        BoardingService::destroy($id);

        return redirect()->route('boarding-services.index');
    }
}