<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Farmer;
use Illuminate\Http\Request;

class FarmerController extends Controller
{
    public function index()
    {
        return response()->json(Farmer::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'farmer_id' => 'required|unique:farmers',
            'name' => 'required',
            'mobile' => 'required',
            'aadhaar_number' => 'required|unique:farmers',
            'address' => 'required',
            'land_area' => 'required',
            'crop_type' => 'required',
            'village' => 'required',
            'district' => 'required',
        ]);

        $farmer = Farmer::create($validated);
        return response()->json($farmer, 201);
    }

    public function show(Farmer $farmer)
    {
        return response()->json($farmer);
    }

    public function update(Request $request, Farmer $farmer)
    {
        $validated = $request->validate([
            'farmer_id' => 'required|unique:farmers,farmer_id,' . $farmer->id,
            'name' => 'required',
            'mobile' => 'required',
            'aadhaar_number' => 'required|unique:farmers,aadhaar_number,' . $farmer->id,
            'address' => 'required',
            'land_area' => 'required',
            'crop_type' => 'required',
            'village' => 'required',
            'district' => 'required',
        ]);

        $farmer->update($validated);
        return response()->json($farmer);
    }

    public function destroy(Farmer $farmer)
    {
        $farmer->delete();
        return response()->json(null, 204);
    }
}
