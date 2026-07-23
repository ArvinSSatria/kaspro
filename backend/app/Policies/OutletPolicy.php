<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Outlet;
use Illuminate\Auth\Access\HandlesAuthorization;

class OutletPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user) { return $user->hasPermission('outlet.view'); }
    public function view(User $user, Outlet $outlet) { return $user->hasPermission('outlet.view') && $user->company_id === $outlet->company_id; }
    public function create(User $user) { return $user->hasPermission('outlet.create'); }
    public function update(User $user, Outlet $outlet) { return $user->hasPermission('outlet.update') && $user->company_id === $outlet->company_id; }
    public function delete(User $user, Outlet $outlet) { return $user->hasPermission('outlet.delete') && $user->company_id === $outlet->company_id; }
}
