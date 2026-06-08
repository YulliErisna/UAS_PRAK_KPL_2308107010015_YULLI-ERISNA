<?php

namespace Tests\Feature;

use App\Models\Inventory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_get_all_inventories()
    {
        Inventory::factory()->count(5)->create();

        $response = $this->getJson('/api/inventories');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'message',
                     'data',
                     'pagination',
                 ])
                 ->assertJson(['success' => true]);
    }

    /** @test */
    public function it_can_create_an_inventory()
    {
        $payload = [
            'item_name'     => 'Test Laptop',
            'quantity'      => 5,
            'category'      => 'Komputer',
            'location'      => 'Lab A',
            'condition'     => 'Baik',
            'serial_number' => 'TEST-001',
            'purchase_date' => '2024-01-01',
            'description'   => 'Test description',
        ];

        $response = $this->postJson('/api/inventories', $payload);

        $response->assertStatus(201)
                 ->assertJson([
                     'success' => true,
                     'data'    => ['item_name' => 'Test Laptop'],
                 ]);

        $this->assertDatabaseHas('inventories', ['item_name' => 'Test Laptop']);
    }

    /** @test */
    public function it_validates_required_fields_on_create()
    {
        $response = $this->postJson('/api/inventories', []);

        $response->assertStatus(422)
                 ->assertJson(['success' => false])
                 ->assertJsonStructure(['errors']);
    }

    /** @test */
    public function it_can_show_a_single_inventory()
    {
        $inventory = Inventory::factory()->create();

        $response = $this->getJson("/api/inventories/{$inventory->id}");

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'data'    => ['id' => $inventory->id],
                 ]);
    }

    /** @test */
    public function it_returns_404_for_nonexistent_inventory()
    {
        $response = $this->getJson('/api/inventories/99999');

        $response->assertStatus(404)
                 ->assertJson(['success' => false]);
    }

    /** @test */
    public function it_can_update_an_inventory()
    {
        $inventory = Inventory::factory()->create(['condition' => 'Baik']);

        $response = $this->putJson("/api/inventories/{$inventory->id}", [
            'condition' => 'Rusak Ringan',
        ]);

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'data'    => ['condition' => 'Rusak Ringan'],
                 ]);
    }

    /** @test */
    public function it_can_delete_an_inventory()
    {
        $inventory = Inventory::factory()->create();

        $response = $this->deleteJson("/api/inventories/{$inventory->id}");

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('inventories', ['id' => $inventory->id]);
    }

    /** @test */
    public function it_validates_condition_enum()
    {
        $payload = [
            'item_name' => 'Test Item',
            'quantity'  => 1,
            'category'  => 'Elektronik',
            'location'  => 'Lab A',
            'condition' => 'INVALID_CONDITION',
        ];

        $response = $this->postJson('/api/inventories', $payload);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['condition']);
    }
}
