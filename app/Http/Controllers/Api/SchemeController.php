<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Scheme;
use Illuminate\Http\Request;

class SchemeController extends Controller
{
    public function index()
    {
        return response()->json(Scheme::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'subsidy_amount' => 'required|numeric',
        ]);

        $scheme = Scheme::create($validated);
        return response()->json($scheme, 201);
    }

    public function show(Scheme $scheme)
    {
        return response()->json($scheme);
    }

    public function update(Request $request, Scheme $scheme)
    {
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'subsidy_amount' => 'required|numeric',
        ]);

        $scheme->update($validated);
        return response()->json($scheme);
    }

    public function destroy(Scheme $scheme)
    {
        $scheme->delete();
        return response()->json(null, 204);
    }
}
