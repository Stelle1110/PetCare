<?php

namespace App\Http\Controllers;

use App\Models\PetOwner;
use App\Models\Pet;
use App\Models\MedicalRecord;
use App\Models\BoardingService;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOwners = PetOwner::count();
        $totalPets = Pet::count();
        $totalMedicalRecords = MedicalRecord::count();
        $totalBoarding = BoardingService::count();

        $latestBoardings = BoardingService::with('pet.owner')->orderBy('created_at', 'desc')->take(5)->get();

        return view('dashboard', compact(
            'totalOwners',
            'totalPets',
            'totalMedicalRecords',
            'totalBoarding',
            'latestBoardings'
        ));
    }
}