<?php
namespace App\Http\Controllers;

use App\Models\Warehouse;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Validation\ValidationException;

class WarehouseController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('viewAny', Warehouse::class);
        $warehouses = Warehouse::with('outlet')->get();
        return response()->json(['success' => true, 'message' => 'Warehouses retrieved', 'data' => $warehouses, 'meta' => null]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Warehouse::class);
        $validated = $request->validate([
            'outlet_id' => 'nullable|exists:outlets,id',
            'code' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if (!empty($validated['outlet_id'])) {
            $outlet = Outlet::find($validated['outlet_id']);
            if (!$outlet || ($outlet->company_id !== $request->user()->company_id && $request->user()->company_id !== null)) {
                throw ValidationException::withMessages(['outlet_id' => 'Invalid outlet']);
            }
        }

        $warehouse = Warehouse::create($validated);
        return response()->json(['success' => true, 'message' => 'Warehouse created', 'data' => $warehouse, 'meta' => null]);
    }

    public function show(Warehouse $warehouse)
    {
        $this->authorize('view', $warehouse);
        return response()->json(['success' => true, 'message' => 'Warehouse retrieved', 'data' => $warehouse->load('outlet'), 'meta' => null]);
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $this->authorize('update', $warehouse);
        $validated = $request->validate([
            'outlet_id' => 'nullable|exists:outlets,id',
            'code' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if (!empty($validated['outlet_id'])) {
            $outlet = Outlet::find($validated['outlet_id']);
            if (!$outlet || ($outlet->company_id !== $request->user()->company_id && $request->user()->company_id !== null)) {
                throw ValidationException::withMessages(['outlet_id' => 'Invalid outlet']);
            }
        }

        $warehouse->update($validated);
        return response()->json(['success' => true, 'message' => 'Warehouse updated', 'data' => $warehouse, 'meta' => null]);
    }

    public function destroy(Warehouse $warehouse)
    {
        $this->authorize('delete', $warehouse);
        $warehouse->delete();
        return response()->json(['success' => true, 'message' => 'Warehouse deleted', 'data' => null, 'meta' => null]);
    }
}
