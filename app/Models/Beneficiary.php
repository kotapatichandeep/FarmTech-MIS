<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beneficiary extends Model
{
    use HasFactory;

    protected $fillable = ['farmer_id', 'scheme_id', 'status', 'subsidy_details'];

    public function farmer()
    {
        return $this->belongsTo(Farmer::class);
    }

    public function scheme()
    {
        return $this->belongsTo(Scheme::class);
    }
}
