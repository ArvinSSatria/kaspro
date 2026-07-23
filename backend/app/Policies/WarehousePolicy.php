<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Auth\Access\HandlesAuthorization;

class WarehousePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user) { return $user->hasPermission('warehouse.view'); }
    public function view(User $user, Warehouse $warehouse) { return $user->hasPermission('warehouse.view') && $user->company_id === $warehouse->company_id; }
    public function create(User $user) { return $user->hasPermission('warehouse.create'); }
    public function update(User $user, Warehouse $warehouse) { return $user->hasPermission('warehouse.update') && $user->company_id === $warehouse->company_id; }
    public function delete(User $user, Warehouse $warehouse) { return $user->hasPermission('warehouse.delete') && $user->company_id === $warehouse->company_id; }
}
