<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'pet_id',
        'visit_date',
        'examination_date',
        'veterinarian_name',
        'complaint',
        'diagnosis',
        'treatment',
        'notes',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'examination_date' => 'date',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }
}