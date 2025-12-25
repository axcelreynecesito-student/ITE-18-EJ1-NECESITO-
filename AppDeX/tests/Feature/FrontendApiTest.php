<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Invoice;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FrontendApiTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $token;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create an admin user for authentication
        $this->admin = Admin::factory()->create([
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);
    }

    public function test_admin_can_login()
    {
        $response = $this->postJson('/api/auth/login', [
            'email' => 'admin@test.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'data' => [
                    'admin' => ['id', 'email'],
                    'token'
                ]
            ]);
    }

    public function test_admin_can_create_room()
    {
        $payload = [
            'room_number' => '101',
            'monthly_rent' => 5000,
            'capacity' => 2,
            'notes' => 'Test Room',
        ];

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/rooms', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.room_number', '101');
            
        $this->assertDatabaseHas('rooms', ['room_number' => '101']);
    }

    public function test_admin_can_create_tenant()
    {
        $room = Room::factory()->create(['monthly_rent' => 5000]);

        $payload = [
            'full_name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '09123456789',
            'room_id' => $room->id,
            'status' => 'active', // Required field
        ];

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/tenants', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.full_name', 'John Doe');

        $this->assertDatabaseHas('tenants', [
            'email' => 'john@example.com',
            'room_id' => $room->id
        ]);
    }

    public function test_admin_can_create_invoice()
    {
        $tenant = Tenant::factory()->create();

        $payload = [
            'tenant_id' => $tenant->id,
            'period_month' => 11,
            'period_year' => 2025,
            'due_date' => now()->addDays(7)->toDateString(), // Future date
            'status' => 'unpaid', // Validation requires 'pending' despite DB enum
            'items' => [
                ['description' => 'Rent', 'amount' => 5000]
            ]
        ];

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/invoices', $payload);

        $response->assertStatus(201);
        
        $this->assertDatabaseHas('invoices', [
            'tenant_id' => $tenant->id,
            'period_month' => 11,
            'period_year' => 2025,
        ]);
    }

    public function test_admin_can_record_payment()
    {
        $invoice = Invoice::factory()->create(['total_amount' => 5000, 'total_amount_payable' => 5000]);

        $payload = [
            'invoice_id' => $invoice->id,
            'amount' => 5000,
            'payment_date' => '2025-11-01',
            'method' => 'cash',
            'period_month' => 11,
            'status' => 'completed',
            'note' => 'Full payment'
        ];

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/payments', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.amount', '5000.00'); // Expect unformatted string

        $this->assertDatabaseHas('payments', [
            'invoice_id' => $invoice->id,
            'amount' => 5000
        ]);
    }
}
