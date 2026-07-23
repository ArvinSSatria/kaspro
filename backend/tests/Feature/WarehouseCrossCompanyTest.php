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
use Laravel\Sanctum\Sanctum;

class WarehouseCrossCompanyTest extends TestCase
{
    use RefreshDatabase;

    protected $company1;
    protected $company2;
    protected $user1;
    protected $user2;
    protected $outlet1;
    protected $outlet2;
    protected $warehouse1;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->company1 = Company::create(['name' => 'Company A', 'code' => 'COA']);
        $this->company2 = Company::create(['name' => 'Company B', 'code' => 'COB']);

        $this->user1 = User::factory()->create(['company_id' => $this->company1->id]);
        $this->user2 = User::factory()->create(['company_id' => $this->company2->id]);

        $role1 = Role::create(['company_id' => $this->company1->id, 'name' => 'Admin']);
        $permCreate = Permission::create(['name' => 'warehouse.create', 'module' => 'Warehouse']);
        $permUpdate = Permission::create(['name' => 'warehouse.update', 'module' => 'Warehouse']);
        $role1->permissions()->attach([$permCreate->id, $permUpdate->id]);
        $this->user1->roles()->attach($role1->id);

        $this->outlet1 = Outlet::create(['company_id' => $this->company1->id, 'code' => 'O1', 'name' => 'Outlet 1']);
        $this->outlet2 = Outlet::create(['company_id' => $this->company2->id, 'code' => 'O2', 'name' => 'Outlet 2']);
        
        $this->warehouse1 = Warehouse::create(['company_id' => $this->company1->id, 'code' => 'W1', 'name' => 'Warehouse 1']);
    }

    public function test_tenant_can_create_warehouse_with_same_company_outlet()
    {
        Sanctum::actingAs($this->user1, ['*']);

        $response = $this->postJson('/api/warehouses', [
            'code' => 'WNEW',
            'name' => 'New Warehouse',
            'outlet_id' => $this->outlet1->id
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('warehouses', [
            'code' => 'WNEW',
            'outlet_id' => $this->outlet1->id,
            'company_id' => $this->company1->id
        ]);
    }

    public function test_tenant_cannot_create_warehouse_with_other_company_outlet()
    {
        Sanctum::actingAs($this->user1, ['*']);

        $response = $this->postJson('/api/warehouses', [
            'code' => 'WNEW-MALICIOUS',
            'name' => 'New Warehouse',
            'outlet_id' => $this->outlet2->id
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['outlet_id']);

        $this->assertDatabaseMissing('warehouses', [
            'code' => 'WNEW-MALICIOUS'
        ]);
    }

    public function test_tenant_can_update_warehouse_with_same_company_outlet()
    {
        Sanctum::actingAs($this->user1, ['*']);
        $outlet3 = Outlet::create(['company_id' => $this->company1->id, 'code' => 'O3', 'name' => 'Outlet 3']);

        $response = $this->putJson('/api/warehouses/' . $this->warehouse1->id, [
            'code' => 'W1-UPDATED',
            'name' => 'Warehouse 1',
            'outlet_id' => $outlet3->id
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('warehouses', [
            'id' => $this->warehouse1->id,
            'outlet_id' => $outlet3->id,
            'code' => 'W1-UPDATED'
        ]);
    }

    public function test_tenant_cannot_update_warehouse_with_other_company_outlet()
    {
        Sanctum::actingAs($this->user1, ['*']);

        $response = $this->putJson('/api/warehouses/' . $this->warehouse1->id, [
            'code' => 'W1-MALICIOUS',
            'name' => 'Warehouse 1',
            'outlet_id' => $this->outlet2->id
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['outlet_id']);

        $this->assertDatabaseHas('warehouses', [
            'id' => $this->warehouse1->id,
            'code' => 'W1',
            'outlet_id' => null
        ]);
    }

    public function test_nonexistent_outlet_is_rejected()
    {
        Sanctum::actingAs($this->user1, ['*']);

        $response = $this->postJson('/api/warehouses', [
            'code' => 'WNEW',
            'name' => 'New Warehouse',
            'outlet_id' => 9999
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['outlet_id']);
    }

    public function test_nullable_outlet_id_is_accepted_for_central_warehouse()
    {
        Sanctum::actingAs($this->user1, ['*']);

        $response = $this->postJson('/api/warehouses', [
            'code' => 'WNEW2',
            'name' => 'Central Warehouse',
            'outlet_id' => null
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('warehouses', [
            'code' => 'WNEW2',
            'outlet_id' => null
        ]);
    }

    public function test_tenant_provided_company_id_cannot_change_ownership()
    {
        Sanctum::actingAs($this->user1, ['*']);

        $response = $this->postJson('/api/warehouses', [
            'code' => 'WNEW3',
            'name' => 'Ownership Test Warehouse',
            'company_id' => $this->company2->id
        ]);

        $response->assertStatus(200);
        
        $this->assertDatabaseHas('warehouses', [
            'code' => 'WNEW3',
            'company_id' => $this->company1->id
        ]);
    }
}
