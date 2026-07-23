<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Company;
use App\Models\Outlet;

class Phase1Test extends TestCase
{
    use RefreshDatabase;

    public function test_auth_login()
    {
        $company = Company::create(['name' => 'Test Co', 'code' => 'TEST']);
        $user = User::factory()->create(['company_id' => $company->id, 'password' => bcrypt('password')]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['success', 'data' => ['access_token', 'user']]);
    }

    public function test_tenant_isolation()
    {
        $company1 = Company::create(['name' => 'Co 1']);
        $company2 = Company::create(['name' => 'Co 2']);

        $user1 = User::factory()->create(['company_id' => $company1->id]);
        $user2 = User::factory()->create(['company_id' => $company2->id]);
        
        $this->actingAs($user1);
        Outlet::create(['name' => 'Outlet 1']);
        
        $this->actingAs($user2);
        Outlet::create(['name' => 'Outlet 2']);

        $this->actingAs($user1);

        // When retrieving outlets, user1 should only see Outlet 1
