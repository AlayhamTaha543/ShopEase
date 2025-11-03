<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use App\Models\StoreAdmin;
use App\Models\Driver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Assuming you have an admin authenticated via Sanctum
        $this->admin = Admin::factory()->create();  // Admin factory
        // $this->actingAs($this->admin, 'sanctum');  // Authenticated admin
    }

    /** @test */
    public function admin_can_create_a_new_customer_account()
    {
        $data = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'phone_number' => '1234567890',
        ];

        $response = $this->postJson('/admin/accounts/customer', $data);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Customer created successfully']);

        $this->assertDatabaseHas('users', ['email' => 'john@example.com']);
    }

    /** @test */
    public function admin_can_modify_an_existing_store_owner()
    {
        $storeOwner = StoreAdmin::factory()->create([
            'email' => 'storeowner@example.com',
            'first_name' => 'OldName',
        ]);

        $data = [
            'first_name' => 'NewName',
        ];

        $response = $this->putJson("/admin/accounts/{$storeOwner->id}/store_owner", $data);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Store owner updated successfully']);

        $this->assertDatabaseHas('store_admins', ['id' => $storeOwner->id, 'first_name' => 'NewName']);
    }

    /** @test */
    public function admin_can_delete_a_driver_account()
    {
        $driver = Driver::factory()->create([
            'email' => 'driver@example.com',
        ]);

        $response = $this->deleteJson("/admin/accounts/{$driver->id}/driver");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Driver deleted successfully']);

        $this->assertDatabaseMissing('drivers', ['id' => $driver->id]);
    }

    /** @test */
    public function admin_can_view_all_orders_across_the_app()
    {
        // Assuming you have some orders in the system
        $response = $this->getJson('/admin/orders');

        $response->assertStatus(200)
            ->assertJsonStructure([
                '*' => [
                    'id',
                    'status',
                    'total_price',
                    'order_items',
                ]
            ]);
    }

    // Additional tests can include:
    // - Validation errors (e.g., missing fields, invalid data)
    // - Unauthorized access (ensure only admin roles can access these endpoints)
}
