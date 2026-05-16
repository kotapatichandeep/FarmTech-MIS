<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use Illuminate\Http\Request;

class FarmerController extends Controller
{
    public function index(Request $request)
    {
        $query = Farmer::query();
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('farmer_id', 'like', '%' . $request->search . '%');
        }
        $farmers = $query->paginate(10);
        return view('farmers.index', compact('farmers'));
    }

    public function create()
    {
        return view('farmers.create');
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

        Farmer::create($validated);
        return redirect()->route(auth()->user()->role . '.farmers.index')->with('success', 'Farmer added successfully.');
    }

    public function show(Farmer $farmer)
    {
        return view('farmers.show', compact('farmer'));
    }

    public function edit(Farmer $farmer)
    {
        return view('farmers.edit', compact('farmer'));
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
        return redirect()->route(auth()->user()->role . '.farmers.index')->with('success', 'Farmer updated successfully.');
    }

    public function destroy(Farmer $farmer)
    {
        $farmer->delete();
        return redirect()->route(auth()->user()->role . '.farmers.index')->with('success', 'Farmer deleted successfully.');
    }
}
