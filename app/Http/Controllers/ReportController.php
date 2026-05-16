<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\Sale;
use App\Models\Beneficiary;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $stats = [
            'total_sales' => Sale::sum('total_amount'),
            'sales_by_product' => DB::table('sales')
                ->join('products', 'sales.product_id', '=', 'products.id')
                ->select('products.name', DB::raw('SUM(sales.total_amount) as total'))
                ->groupBy('products.name')
                ->get(),
            'beneficiary_status' => Beneficiary::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->get(),
            'farmers_by_district' => Farmer::select('district', DB::raw('count(*) as count'))
                ->groupBy('district')
                ->get(),
        ];

        return view('reports.index', compact('stats'));
    }
}
