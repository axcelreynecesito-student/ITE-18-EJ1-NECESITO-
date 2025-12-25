<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Room;

class RoomFactory extends Factory
{
    public function definition(): array
    {
        // Generate unique room number
        $attempts = 0;
        $maxAttempts = 100;
        $roomNumber = null;
        
        do {
            $floor = $this->faker->numberBetween(1, 5);
            $room = $this->faker->numberBetween(1, 20);
            $roomNumber = $floor . str_pad($room, 2, '0', STR_PAD_LEFT);
            $attempts++;
            
            // Fallback: if we can't find a unique number, use timestamp-based
            if ($attempts >= $maxAttempts) {
                $roomNumber = 'R' . time() . $this->faker->numberBetween(100, 999);
                break;
            }
        } while (Room::where('room_number', $roomNumber)->exists());
        
        return [
            'room_number' => $roomNumber,
            'monthly_rent' => $this->faker->randomFloat(2, 2500, 6000),
            'capacity' => $this->faker->numberBetween(1, 4),
            'notes' => $this->faker->optional(0.7)->randomElement([
                'Ground floor single',
                'Windowed room',
                'Near laundry',
                'Quiet corner',
                'Shared double',
                'Twin beds',
                'Balcony access',
                'Master room',
                'Attic single',
                'Budget single',
                'Corner with window',
                'Near stairs',
                'Top floor',
                'Private bathroom',
                'Shared bathroom',
            ]),
        ];
    }
}
