<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Farmer;
use App\Models\Group;
use App\Models\Scheme;
use App\Models\Beneficiary;
use App\Models\Product;
use App\Models\User;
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
            'totalUsers' => User::count(),
            'recentActivities' => Beneficiary::with(['farmer', 'scheme'])->latest()->take(5)->get()
        ];

        return view('admin.dashboard', $data);
    }
}
