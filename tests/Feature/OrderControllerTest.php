<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Order;

class OrderControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate:fresh');
    }

    public function test_can_create_order_with_valid_data(): void
    {
        $orderData = [
            'customer_name' => 'Test Customer',
            'item_name' => 'Test Diamond Ring',
            'price' => 99.99
        ];

        $response = $this->postJson('/api/v1/orders', $orderData);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         'id',
                         'customer_name',
                         'item_name',
                         'price',
                         'status',
                         'created_at',
                         'updated_at'
                     ],
                     'message'
                 ]);

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Test Customer',
            'item_name' => 'Test Diamond Ring',
            'price' => 99.99,
            'status' => 'pending'
        ]);
    }

    public function test_validation_fails_with_invalid_data(): void
    {
        $invalidData = [
            'customer_name' => '',
            'item_name' => 'A',
            'price' => -10
        ];

        $response = $this->postJson('/api/v1/orders', $invalidData);

        $response->assertStatus(422)
                 ->assertJsonStructure([
                     'success',
                     'errors',
                     'message'
                 ])
                 ->assertJson(['success' => false]);
    }

    public function test_can_get_all_orders(): void
    {
        Order::factory()->count(5)->create();

        $response = $this->getJson('/api/v1/orders');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         '*' => [
                             'id',
                             'customer_name',
                             'item_name',
                             'price',
                             'status',
                             'created_at',
                             'updated_at'
                         ]
                     ],
                     'pagination'
                 ]);
    }

    public function test_can_update_pending_order_status(): void
    {
        $order = Order::factory()->pending()->create();

        $response = $this->patchJson("/api/v1/orders/{$order->id}", [
            'status' => 'paid'
        ]);

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'data' => ['status' => 'paid']
                 ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'paid'
        ]);
    }

    public function test_cannot_update_non_pending_order(): void
    {
        $order = Order::factory()->paid()->create();

        $response = $this->patchJson("/api/v1/orders/{$order->id}", [
            'status' => 'cancelled'
        ]);

        $response->assertStatus(400)
                 ->assertJson([
                     'success' => false
                 ]);
    }

    public function test_health_endpoint_works(): void
    {
        $response = $this->getJson('/api/health');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'status',
                     'timestamp',
                     'service',
                     'version',
                     'php_version',
                     'database'
                 ]);
    }

    public function test_order_statistics_endpoint(): void
    {
        Order::factory()->pending()->count(3)->create();
        Order::factory()->paid()->count(2)->create();
        Order::factory()->state(['status' => 'cancelled'])->count(1)->create();

        $response = $this->getJson('/api/v1/orders-stats');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         'total_orders',
                         'pending_orders',
                         'paid_orders',
                         'cancelled_orders',
                         'total_revenue',
                         'average_order_value'
                     ],
                     'message'
                 ]);

        $data = $response->json('data');

        $this->assertEquals(6, $data['total_orders']);
        $this->assertEquals(3, $data['pending_orders']);
        $this->assertEquals(2, $data['paid_orders']);
        $this->assertEquals(1, $data['cancelled_orders']);

        $this->assertEquals(
            $data['pending_orders'] + $data['paid_orders'] + $data['cancelled_orders'],
            $data['total_orders']
        );
    }
}
