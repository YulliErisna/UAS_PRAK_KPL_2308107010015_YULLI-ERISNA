<?php

namespace Database\Factories;

use App\Models\Inventory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inventory>
 */
class InventoryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = Inventory::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            'Elektronik', 'Alat Ukur', 'Furniture', 'Komputer',
            'Perangkat Jaringan', 'Alat Optik', 'Kimia', 'Mekanik',
        ];

        $locations = [
            'Lab Komputer A', 'Lab Komputer B', 'Lab Jaringan',
            'Lab Fisika', 'Lab Kimia', 'Ruang Server',
            'Gudang Elektronik', 'Ruang Kelas 101', 'Ruang Kelas 102',
        ];

        $conditions = ['Baik', 'Rusak Ringan', 'Rusak Berat', 'Tidak Layak Pakai'];

        $items = [
            ['name' => 'Laptop Lenovo ThinkPad', 'cat' => 'Komputer'],
            ['name' => 'Monitor Dell 24 inch', 'cat' => 'Elektronik'],
            ['name' => 'Proyektor Epson EB-X41', 'cat' => 'Elektronik'],
            ['name' => 'Osiloskop Digital', 'cat' => 'Alat Ukur'],
            ['name' => 'Multimeter Digital', 'cat' => 'Alat Ukur'],
            ['name' => 'Switch Cisco 24 Port', 'cat' => 'Perangkat Jaringan'],
            ['name' => 'Router MikroTik RB450G', 'cat' => 'Perangkat Jaringan'],
            ['name' => 'Access Point TP-Link', 'cat' => 'Perangkat Jaringan'],
            ['name' => 'Meja Laboratorium', 'cat' => 'Furniture'],
            ['name' => 'Kursi Ergonomis', 'cat' => 'Furniture'],
            ['name' => 'Server HP ProLiant', 'cat' => 'Komputer'],
            ['name' => 'UPS APC 1000VA', 'cat' => 'Elektronik'],
            ['name' => 'Printer HP LaserJet', 'cat' => 'Elektronik'],
            ['name' => 'Scanner Epson', 'cat' => 'Elektronik'],
            ['name' => 'Kamera Mikroskop', 'cat' => 'Alat Optik'],
        ];

        $item = $this->faker->randomElement($items);

        return [
            'item_name'     => $item['name'] . ' ' . $this->faker->bothify('##??'),
            'quantity'      => $this->faker->numberBetween(1, 50),
            'category'      => $item['cat'] ?? $this->faker->randomElement($categories),
            'location'      => $this->faker->randomElement($locations),
            'condition'     => $this->faker->randomElement($conditions),
            'serial_number' => strtoupper($this->faker->bothify('INV-####-????')),
            'purchase_date' => $this->faker->dateTimeBetween('-5 years', 'now')->format('Y-m-d'),
            'description'   => $this->faker->optional(0.7)->sentence(10),
        ];
    }

    /**
     * Indicate that the item is in good condition.
     */
    public function good(): static
    {
        return $this->state(fn (array $attributes) => [
            'condition' => 'Baik',
        ]);
    }

    /**
     * Indicate that the item is damaged.
     */
    public function damaged(): static
    {
        return $this->state(fn (array $attributes) => [
            'condition' => 'Rusak Berat',
        ]);
    }
}
