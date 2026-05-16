<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\Group;
use App\Models\Scheme;
use App\Models\Beneficiary;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalFarmers' => Farmer::count(),
            'totalGroups' => Group::count(),
            'totalSchemes' => Scheme::count(),
            'approvedBeneficiaries' => Beneficiary::where('status', 'Approved')->count(),
            'productsCount' => Product::count(),
            'recentActivities' => Beneficiary::with(['farmer', 'scheme'])->latest()->take(5)->get()
        ];

        return view('dashboard', $data);
    }
}
