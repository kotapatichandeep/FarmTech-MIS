<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scheme extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'subsidy_amount'];

    public function beneficiaries()
    {
        return $this->hasMany(Beneficiary::class);
    }

    public function farmers()
    {
        return $this->belongsToMany(Farmer::class, 'beneficiaries');
    }
}
