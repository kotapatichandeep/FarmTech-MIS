<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index()
    {
        $groups = Group::paginate(10);
        return view('groups.index', compact('groups'));
    }

    public function create()
    {
        return view('groups.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'type' => 'required|in:SHG,FPG',
            'district' => 'required',
            'product_category' => 'required',
            'member_count' => 'required|integer',
        ]);

        Group::create($validated);
        return redirect()->route(auth()->user()->role . '.groups.index')->with('success', 'Group created successfully.');
    }

    public function show(Group $group)
    {
        return view('groups.show', compact('group'));
    }

    public function edit(Group $group)
    {
        return view('groups.edit', compact('group'));
    }

    public function update(Request $request, Group $group)
    {
        $validated = $request->validate([
            'name' => 'required',
            'type' => 'required|in:SHG,FPG',
            'district' => 'required',
            'product_category' => 'required',
            'member_count' => 'required|integer',
        ]);

        $group->update($validated);
        return redirect()->route(auth()->user()->role . '.groups.index')->with('success', 'Group updated successfully.');
    }

    public function destroy(Group $group)
    {
        $group->delete();
        return redirect()->route(auth()->user()->role . '.groups.index')->with('success', 'Group deleted successfully.');
    }
}
