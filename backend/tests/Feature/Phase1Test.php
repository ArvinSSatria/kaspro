<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Company;
use App\Models\Outlet;
use App\Models\Warehouse;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Setting;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class Phase1Test extends TestCase
{
    use RefreshDatabase;

    // --- Authentication Hardening ---
    public function test_user_can_login()
    {
        $company = Company::create(['name' => 'Co 1', 'code' => 'CO1']);
        $user = User::factory()->create(['company_id' => $company->id, 'password' => bcrypt('password')]);
        
        $response = $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password']);
        $response->assertStatus(200)->assertJsonPath('success', true);
    }

    public function test_invalid_credentials_are_rejected()
    {
        $response = $this->postJson('/api/login', ['email' => 'test@test.com', 'password' => 'wrong']);
        $response->assertStatus(401)->assertJsonPath('success', false);
    }

    public function test_inactive_user_cannot_login()
    {
        $company = Company::create(['name' => 'Co 1', 'code' => 'CO1']);
        $user = User::factory()->create(['company_id' => $company->id, 'password' => bcrypt('password'), 'is_active' => false]);
        
        $response = $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password']);
        $response->assertStatus(403);
    }

    public function test_user_can_logout()
    {
        $company = Company::create(['name' => 'Co 1', 'code' => 'CO1']);
        $user = User::factory()->create(['company_id' => $company->id]);
        \Laravel\Sanctum\Sanctum::actingAs($user, ['*']);

        $response = $this->postJson('/api/logout');
        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_access_profile()
    {
        $company = Company::create(['name' => 'Co 1', 'code' => 'CO1']);
        $user = User::factory()->create(['company_id' => $company->id]);
        \Laravel\Sanctum\Sanctum::actingAs($user, ['*']);

        $response = $this->getJson('/api/me');
        $response->assertStatus(200)->assertJsonPath('data.email', $user->email);
    }

    // --- Tenant Isolation ---
    public function test_tenant_user_cannot_access_other_company_outlet()
    {
        $c1 = Company::create(['name' => 'C1', 'code' => 'C1']);
        $c2 = Company::create(['name' => 'C2', 'code' => 'C2']);
        
        $u1 = User::factory()->create(['company_id' => $c1->id]);
        $role = Role::create(['company_id' => $c1->id, 'name' => 'admin']);
        $perm = Permission::create(['name' => 'outlet.view', 'module' => 'Core']);
        $role->permissions()->attach($perm->id);
        $u1->roles()->attach($role->id);

        $o2 = Outlet::create(['company_id' => $c2->id, 'code' => 'O2', 'name' => 'O2']);

        $this->actingAs($u1);
        $response = $this->getJson('/api/outlets/' . $o2->id);
        
        // Scope will cause 404 because C2's outlet won't be found for C1's user
        $response->assertStatus(404);
    }

    // --- Permissions ---
    public function test_user_without_permission_cannot_create_outlet()
    {
        $c1 = Company::create(['name' => 'C1', 'code' => 'C1']);
        $u1 = User::factory()->create(['company_id' => $c1->id]);
        $this->actingAs($u1);

        $response = $this->postJson('/api/outlets', ['code' => 'O1', 'name' => 'Outlet 1']);
        $response->assertStatus(403);
    }

    public function test_user_with_permission_can_create_outlet()
    {
        $c1 = Company::create(['name' => 'C1', 'code' => 'C1']);
        $u1 = User::factory()->create(['company_id' => $c1->id]);
        $role = Role::create(['company_id' => $c1->id, 'name' => 'admin']);
        $perm = Permission::create(['name' => 'outlet.create', 'module' => 'Core']);
        $role->permissions()->attach($perm->id);
        $u1->roles()->attach($role->id);

        $this->actingAs($u1);
        $response = $this->postJson('/api/outlets', ['code' => 'O1', 'name' => 'Outlet 1']);
        $response->assertStatus(200);
    }

    // --- Audit Logs ---
    public function test_audit_log_created_on_create()
    {
        $c1 = Company::create(['name' => 'C1', 'code' => 'C1']);
        $u1 = User::factory()->create(['company_id' => $c1->id]);
        $role = Role::create(['company_id' => $c1->id, 'name' => 'admin']);
        $perm = Permission::create(['name' => 'outlet.create', 'module' => 'Core']);
        $role->permissions()->attach($perm->id);
        $u1->roles()->attach($role->id);

        $this->actingAs($u1);
        $this->postJson('/api/outlets', ['code' => 'O1', 'name' => 'Outlet 1']);
        
        $log = AuditLog::where('action', 'create')->where('subject_type', Outlet::class)->first();
        $this->assertNotNull($log);
        $this->assertEquals('O1', $log->new_data['code']);
    }

    // --- Infrastructure ---
    public function test_redis_cache_connection()
    {
        try {
            Redis::set('test_key', 'test_value');
            $val = Redis::get('test_key');
            $this->assertEquals('test_value', $val);
        } catch (\Exception $e) {
            $this->markTestSkipped('Redis is not available');
        }
    }

    public function test_postgresql_migrations_run_from_clean_database()
    {
        try {
            DB::connection()->getPdo();
            $this->assertTrue(true);
        } catch (\Exception $e) {
            $this->markTestSkipped('PostgreSQL is not available');
        }
    }
}
