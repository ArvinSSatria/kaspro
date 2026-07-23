<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use Illuminate\Http\Request;

class OutletController extends Controller
{
    public function index(Request $request)
    {
        // company_id is automatically filtered by BelongsToCompany global scope
        $outlets = Outlet::all();
        return response()->json(['success' => true, 'data' => $outlets]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $outlet = Outlet::create($validated);
        return response()->json(['success' => true, 'data' => $outlet]);
    }

    public function show(Outlet $outlet)
    {
        return response()->json(['success' => true, 'data' => $outlet]);
    }

    public function update(Request $request, Outlet $outlet)
    {
        $validated = $request->validate([
            'code' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $outlet->update($validated);
        return response()->json(['success' => true, 'data' => $outlet]);
    }

    public function destroy(Outlet $outlet)
    {
        $outlet->delete();
        return response()->json(['success' => true, 'message' => 'Outlet deleted']);
    }
}
