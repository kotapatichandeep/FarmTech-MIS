<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Farmer;
use App\Models\Group;
use App\Models\Scheme;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Beneficiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@farmtech.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Staff User
        User::create([
            'name' => 'Staff User',
            'email' => 'staff@farmtech.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);

        // Sample Farmers
        $f1 = Farmer::create([
            'farmer_id' => 'FT-001',
            'name' => 'John Doe',
            'mobile' => '9876543210',
            'aadhaar_number' => '123456789012',
            'address' => '123 Farm Road',
            'land_area' => '5 Acres',
            'crop_type' => 'Paddy',
            'village' => 'Village A',
            'district' => 'District X'
        ]);

        $f2 = Farmer::create([
            'farmer_id' => 'FT-002',
            'name' => 'Jane Smith',
            'mobile' => '9876543211',
            'aadhaar_number' => '123456789013',
            'address' => '456 Agri Lane',
            'land_area' => '3 Acres',
            'crop_type' => 'Maize',
            'village' => 'Village B',
            'district' => 'District X'
        ]);

        // Sample Groups
        Group::create([
            'name' => 'Unity SHG',
            'type' => 'SHG',
            'district' => 'District X',
            'product_category' => 'Dairy',
            'member_count' => 12
        ]);

        Group::create([
            'name' => 'Progressive FPG',
            'type' => 'FPG',
            'district' => 'District Y',
            'product_category' => 'Grains',
            'member_count' => 25
        ]);

        // Sample Schemes
        $s1 = Scheme::create([
            'name' => 'PM-KISAN',
            'description' => 'Income support to all landholding farmers.',
            'subsidy_amount' => 6000
        ]);

        $s2 = Scheme::create([
            'name' => 'Crop Insurance',
            'description' => 'Financial support to farmers in case of crop failure.',
            'subsidy_amount' => 15000
        ]);

        // Sample Products
        Product::create([
            'name' => 'Organic Rice',
            'raw_material' => 'Paddy',
            'quantity' => '500 KG',
            'market_price' => 45.00,
            'processing_type' => 'Milled'
        ]);

        Product::create([
            'name' => 'Cold Pressed Oil',
            'raw_material' => 'Groundnut',
            'quantity' => '100 Liters',
            'market_price' => 180.00,
            'processing_type' => 'Cold Press'
        ]);

        // Sample Beneficiaries
        Beneficiary::create([
            'farmer_id' => $f1->id,
            'scheme_id' => $s1->id,
            'status' => 'Approved',
            'subsidy_details' => 'First installment received'
        ]);

        Beneficiary::create([
            'farmer_id' => $f2->id,
            'scheme_id' => $s2->id,
            'status' => 'Pending',
            'subsidy_details' => 'Application under review'
        ]);

        // Sample Sales
        $p1 = Product::first();
        Sale::create([
            'product_id' => $p1->id,
            'quantity' => 10,
            'sale_price' => 50,
            'total_amount' => 500,
            'sale_date' => now()->subDays(2)
        ]);

        Sale::create([
            'product_id' => $p1->id,
            'quantity' => 5,
            'sale_price' => 55,
            'total_amount' => 275,
            'sale_date' => now()->subDays(1)
        ]);
    }
}
