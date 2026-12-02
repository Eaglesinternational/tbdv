<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FamilyPackage;
use Illuminate\Http\Request;

class FamilyPackageController extends Controller
{
    public function index()
    {
        $packages = FamilyPackage::latest()->get();
        return view('admin.family-packages.index', compact('packages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:100',
            'min_students'     => 'required|integer|min:2|max:10',
            'max_students'     => 'required|integer|gte:min_students|max:10',
            'discount_percent' => 'required|numeric|min:1|max:100',
        ]);

        FamilyPackage::create($request->only(['name', 'min_students', 'max_students', 'discount_percent']));
        return back()->with('success', 'Family package created.');
    }

    public function update(Request $request, FamilyPackage $familyPackage)
    {
        $request->validate([
            'name'             => 'required|string|max:100',
            'min_students'     => 'required|integer|min:2|max:10',
            'max_students'     => 'required|integer|gte:min_students|max:10',
            'discount_percent' => 'required|numeric|min:1|max:100',
            'is_active'        => 'boolean',
        ]);

        $familyPackage->update($request->only(['name', 'min_students', 'max_students', 'discount_percent', 'is_active']));
        return back()->with('success', 'Package updated.');
    }

    public function destroy(FamilyPackage $familyPackage)
    {
        $familyPackage->delete();
        return back()->with('success', 'Package deleted.');
    }
}
