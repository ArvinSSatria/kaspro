<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Company;
use Illuminate\Auth\Access\HandlesAuthorization;

class CompanyPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user) { return $user->company_id === null; } // Only platform admin
    public function create(User $user) { return $user->company_id === null; }
    public function update(User $user, Company $company) { return $user->company_id === null || $user->company_id === $company->id; }
}
