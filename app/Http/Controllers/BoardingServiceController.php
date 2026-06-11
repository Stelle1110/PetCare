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

                // Search by room ID (Kamar 01, Kamar 1, 01, etc.)
                $searchClean = trim(preg_replace('/kamar/i', '', $search));
                if (is_numeric($searchClean)) {
                    $q->orWhere('id', (int)$searchClean);
                } else {
                    preg_match('/\d+/', $search, $matches);
                    if (!empty($matches)) {
                        $q->orWhere('id', (int)$matches[0]);
                    }
                }

                $sLower = strtolower($search);
                if (str_contains($sLower, 'terisi') || str_contains($sLower, 'masuk') || str_contains($sLower, 'aktif')) {
                    $q->orWhereIn('status', ['Checked In', 'Booked']);
                }
                if (str_contains($sLower, 'selesai') || str_contains($sLower, 'keluar')) {
                    $q->orWhere('status', 'Checked Out');
                }
                if (str_contains($sLower, 'batal')) {
                    $q->orWhere('status', 'Cancelled');
                }
            });
        }

        $services = $query->orderBy('check_in_date', 'desc')->get();
        $totalActive = BoardingService::whereIn('status', ['Booked', 'Checked In'])->count();
        $totalCompleted = BoardingService::where('status', 'Checked Out')->count();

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
        $service = BoardingService::with('pet.owner')->findOrFail($id);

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