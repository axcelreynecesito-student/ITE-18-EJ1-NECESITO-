<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Room;

class TenantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'full_name' => $this->faker->name(),
            'phone' => $this->faker->optional()->phoneNumber(),
            'email' => $this->faker->optional()->safeEmail(),
            'room_id' => Room::factory(),
            'status' => $this->faker->randomElement(['active', 'vacant', 'reserved', 'checked_out']),
            'active' => true,
        ];
    }
}
