<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed');
    }

    public function test_super_admin_can_access_dashboard()
    {
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->first();
        $response = $this->actingAs($admin)->get('/dashboard');
        
        $response->assertStatus(200);
        $response->assertSee('Platform Overview');
        $response->assertSee('Total Customers');
    }

    public function test_village_admin_can_access_dashboard()
    {
        $admin = User::where('role', User::ROLE_VILLAGE_ADMIN)->first();
        $response = $this->actingAs($admin)->get('/dashboard');
        
        $response->assertStatus(200);
        $response->assertSee('Village Overview');
        $response->assertSee('Managed Packages');
    }

    public function test_customer_cannot_access_dashboard()
    {
        $customer = User::where('role', User::ROLE_CUSTOMER)->first();
        $response = $this->actingAs($customer)->get('/dashboard');
        
        $response->assertStatus(403);
    }
}
