<?php

namespace App\Http\Controllers;

use App\Models\PetOwner;
use App\Models\Pet;
use App\Models\MedicalRecord;
use App\Models\BoardingService;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOwners = PetOwner::count();
        $totalPets = Pet::count();
        $totalMedicalRecords = MedicalRecord::count();
        $totalBoarding = BoardingService::count();
        $totalUsers = User::count();

        $latestBoardings = BoardingService::with('pet.owner')->orderBy('created_at', 'desc')->take(5)->get();

        // Birthday Reminder: pets with birthday in the next 7 days
        $today = now();
        $birthdayPets = Pet::with('owner')
            ->whereNotNull('birth_date')
            ->get()
            ->filter(function ($pet) use ($today) {
                $birthday = \Carbon\Carbon::parse($pet->birth_date)->setYear($today->year);
                if ($birthday->isBefore($today->copy()->startOfDay())) {
                    $birthday->addYear();
                }
                $days = $today->copy()->startOfDay()->diffInDays($birthday, false);
                return $days >= 0 && $days <= 7;
            })
            ->map(function ($pet) use ($today) {
                $birthday = \Carbon\Carbon::parse($pet->birth_date)->setYear($today->year);
                if ($birthday->isBefore($today->copy()->startOfDay())) {
                    $birthday->addYear();
                }
                $pet->days_until_birthday = $today->copy()->startOfDay()->diffInDays($birthday, false);
                $pet->next_birthday = $birthday;
                return $pet;
            })
            ->sortBy('days_until_birthday');

        return view('dashboard', compact(
            'totalOwners',
            'totalPets',
            'totalMedicalRecords',
            'totalBoarding',
            'totalUsers',
            'latestBoardings',
            'birthdayPets'
        ));
    }
}