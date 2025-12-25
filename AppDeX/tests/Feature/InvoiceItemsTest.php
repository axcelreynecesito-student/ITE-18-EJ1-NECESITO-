<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class InvoiceItemsTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = Admin::factory()->create([
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);
    }

    public function test_invoice_items_are_saved_when_creating_invoice()
    {
        $tenant = Tenant::factory()->create();

        $payload = [
            'tenant_id' => $tenant->id,
            'period_month' => 12,
            'period_year' => 2025,
            'due_date' => now()->addDays(7)->toDateString(),
            'status' => 'unpaid',
            'items' => [
                ['description' => 'Rent', 'amount' => 5000.00],
                ['description' => 'Water Bill', 'amount' => 200.50],
            ]
        ];

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/invoices', $payload);

        $response->assertStatus(201);
        
        $invoiceId = $response->json('data.id');
        
        $this->assertDatabaseHas('invoices', [
            'id' => $invoiceId,
            'total_amount' => 5200.50,
        ]);

        $this->assertDatabaseHas('invoice_items', [
            'invoice_id' => $invoiceId,
            'description' => 'Rent',
            'amount' => 5000.00
        ]);

        $this->assertDatabaseHas('invoice_items', [
            'invoice_id' => $invoiceId,
            'description' => 'Water Bill',
            'amount' => 200.50
        ]);
    }

    public function test_invoice_items_are_updated_correctly()
    {
        $tenant = Tenant::factory()->create();
        $invoice = Invoice::factory()->create([
            'tenant_id' => $tenant->id,
            'total_amount' => 5000,
            'total_amount_payable' => 5000
        ]);

        // Create initial item
        $invoice->items()->create(['description' => 'Initial Rent', 'amount' => 5000]);

        $payload = [
            'tenant_id' => $tenant->id,
            'period_month' => $invoice->period_month,
            'period_year' => $invoice->period_year,
            'due_date' => $invoice->due_date->toDateString(),
            'status' => 'unpaid',
            'items' => [
                ['description' => 'New Rent', 'amount' => 6000.00],
            ]
        ];

        $response = $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/invoices/{$invoice->id}", $payload);

        $response->assertStatus(200);

        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'total_amount' => 6000.00,
        ]);

        $this->assertDatabaseMissing('invoice_items', [
            'invoice_id' => $invoice->id,
            'description' => 'Initial Rent',
        ]);

        $this->assertDatabaseHas('invoice_items', [
            'invoice_id' => $invoice->id,
            'description' => 'New Rent',
            'amount' => 6000.00
        ]);
    }

    public function test_available_rooms_logic()
    {
        // Room with capacity 2
        $room = Room::factory()->create(['capacity' => 2, 'room_number' => '101']);

        // No tenants - should be available
        $this->actingAs(User::factory()->create())
             ->getJson('/api/rooms/available')
             ->assertJsonFragment(['room_number' => '101']);

        // Add 1 tenant - should still be available (1/2)
        Tenant::factory()->create(['room_id' => $room->id, 'active' => true]);
        $this->actingAs(User::factory()->create())
             ->getJson('/api/rooms/available')
             ->assertJsonFragment(['room_number' => '101']);

        // Add 2nd tenant - should NOT be available (2/2)
        Tenant::factory()->create(['room_id' => $room->id, 'active' => true]);
        $this->getJson('/api/rooms/available')
             ->assertJsonMissing(['room_number' => '101']);
    }
}
