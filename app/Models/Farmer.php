<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Farmer extends Model
{
    use HasFactory;

    protected $fillable = [
        'farmer_id', 'name', 'mobile', 'aadhaar_number', 'address', 
        'land_area', 'crop_type', 'village', 'district'
    ];

    public function beneficiaries()
    {
        return $this->hasMany(Beneficiary::class);
    }

    public function schemes()
    {
        return $this->belongsToMany(Scheme::class, 'beneficiaries');
    }
}
