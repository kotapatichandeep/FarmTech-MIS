<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Farmer;
use App\Models\Beneficiary;
use App\Models\Scheme;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalFarmers' => Farmer::count(),
            'pendingSchemes' => Beneficiary::where('status', 'Pending')->count(),
            'activeSchemes' => Scheme::count(),
            'recentFarmers' => Farmer::latest()->take(5)->get(),
            'recentAssignments' => Beneficiary::with(['farmer', 'scheme'])->latest()->take(5)->get()
        ];

        return view('staff.dashboard', $data);
    }
}
