<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'pet_name',
        'species',
        'breed',
        'gender',
        'birth_date',
        'photo',
        'notes',
        'weight',
        'color',
    ];

    public function owner()
    {
        return $this->belongsTo(PetOwner::class, 'owner_id');
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function boardingServices()
    {
        return $this->hasMany(BoardingService::class);
    }
}