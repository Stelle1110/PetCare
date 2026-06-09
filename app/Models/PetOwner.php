<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PetOwner extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_name',
        'phone',
        'email',
        'address',
    ];

    public function pets()
    {
        return $this->hasMany(Pet::class, 'owner_id');
    }
}