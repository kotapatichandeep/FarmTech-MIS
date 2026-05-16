<?php

namespace App\Http\Controllers;

use App\Models\Scheme;
use Illuminate\Http\Request;

class SchemeController extends Controller
{
    public function index()
    {
        $schemes = Scheme::paginate(10);
        return view('schemes.index', compact('schemes'));
    }

    public function create()
    {
        return view('schemes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'subsidy_amount' => 'required|numeric',
        ]);

        Scheme::create($validated);
        return redirect()->route(auth()->user()->role . '.schemes.index')->with('success', 'Scheme added successfully.');
    }

    public function show(Scheme $scheme)
    {
        return view('schemes.show', compact('scheme'));
    }

    public function edit(Scheme $scheme)
    {
        return view('schemes.edit', compact('scheme'));
    }

    public function update(Request $request, Scheme $scheme)
    {
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'subsidy_amount' => 'required|numeric',
        ]);

        $scheme->update($validated);
        return redirect()->route(auth()->user()->role . '.schemes.index')->with('success', 'Scheme updated successfully.');
    }

    public function destroy(Scheme $scheme)
    {
        $scheme->delete();
        return redirect()->route(auth()->user()->role . '.schemes.index')->with('success', 'Scheme deleted successfully.');
    }
}
