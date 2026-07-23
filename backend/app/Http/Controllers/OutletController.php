<?php
namespace App\Http\Controllers;

use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class OutletController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('viewAny', Outlet::class);
        $outlets = Outlet::all();
        return response()->json(['success' => true, 'message' => 'Outlets retrieved', 'data' => $outlets, 'meta' => null]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Outlet::class);
        $validated = $request->validate([
            'code' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $outlet = Outlet::create($validated);
        return response()->json(['success' => true, 'message' => 'Outlet created', 'data' => $outlet, 'meta' => null]);
    }

    public function show(Outlet $outlet)
    {
        $this->authorize('view', $outlet);
        return response()->json(['success' => true, 'message' => 'Outlet retrieved', 'data' => $outlet, 'meta' => null]);
    }

    public function update(Request $request, Outlet $outlet)
    {
        $this->authorize('update', $outlet);
        $validated = $request->validate([
            'code' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $outlet->update($validated);
        return response()->json(['success' => true, 'message' => 'Outlet updated', 'data' => $outlet, 'meta' => null]);
    }

    public function destroy(Outlet $outlet)
    {
        $this->authorize('delete', $outlet);
        $outlet->delete();
        return response()->json(['success' => true, 'message' => 'Outlet deleted', 'data' => null, 'meta' => null]);
    }
}
