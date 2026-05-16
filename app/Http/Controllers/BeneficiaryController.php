<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use App\Models\Farmer;
use App\Models\Scheme;
use Illuminate\Http\Request;

class BeneficiaryController extends Controller
{
    public function index(Request $request)
    {
        $query = Beneficiary::with(['farmer', 'scheme']);
        
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $beneficiaries = $query->paginate(10);
        $farmers = Farmer::all();
        $schemes = Scheme::all();
        return view('beneficiaries.index', compact('beneficiaries', 'farmers', 'schemes'));
    }

    public function assign(Request $request)
    {
        $validated = $request->validate([
            'farmer_id' => 'required|exists:farmers,id',
            'scheme_id' => 'required|exists:schemes,id',
            'subsidy_details' => 'nullable|string',
        ]);

        Beneficiary::create($validated);
        return redirect()->route(auth()->user()->role . '.beneficiaries.index')->with('success', 'Scheme assigned to farmer successfully.');
    }

    public function updateStatus(Request $request, Beneficiary $beneficiary)
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,Approved,Rejected',
        ]);

        $beneficiary->update($validated);
        return redirect()->route(auth()->user()->role . '.beneficiaries.index')->with('success', 'Beneficiary status updated successfully.');
    }
}
