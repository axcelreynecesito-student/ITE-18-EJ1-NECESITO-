<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\Room;
use Carbon\Carbon;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = Room::all();
        $totalCapacity = $rooms->sum('capacity');
        $targetOccupancy = floor($totalCapacity * 0.50); // 50% occupancy

        // Predefined tenants to ensure realistic data (5 tenants)
        $predefinedTenants = [
            ['full_name'=>'Juan Dela Cruz','phone'=>'+63 912 345 6789','email'=>'juan@example.com','room_number'=>'101'],
            ['full_name'=>'Maria Santos','phone'=>'+63 917 555 1234','email'=>'maria@example.com','room_number'=>'102'],
            ['full_name'=>'Pedro Reyes','phone'=>'+63 918 222 3333','email'=>'pedro@example.com','room_number'=>'201'],
            ['full_name'=>'Ana Lopez','phone'=>'+63 919 111 2222','email'=>'ana.lopez@example.com','room_number'=>'301'],
            ['full_name'=>'Mark Villanueva','phone'=>'+63 921 444 5555','email'=>'markv@example.com','room_number'=>'302'],
        ];

        $assignedCount = 0;

        foreach ($predefinedTenants as $t) {
            $room = $rooms->where('room_number', $t['room_number'])->first();
            
            // Check if room has space
            $currentOccupants = Tenant::where('room_id', $room->id)->where('status', 'active')->count();
            if ($room && $currentOccupants < $room->capacity) {
                Tenant::updateOrCreate(
                    ['email'=>$t['email']],
                    [
                        'full_name'=>$t['full_name'],
                        'phone'=>$t['phone'],
                        'room_id'=> $room->id,
                        'status'=> 'active',
                        'active'=>1,
                    ]
                );
                $assignedCount++;
            }
        }

        // Fill the rest with factory data up to targetOccupancy
        $needed = $targetOccupancy - $assignedCount;

        if ($needed > 0) {
            // Find rooms with available space
            $availableRooms = $rooms->filter(function($room) {
                 $occupants = Tenant::where('room_id', $room->id)->where('status', 'active')->count();
                 return $occupants < $room->capacity;
            });

            foreach(range(1, $needed) as $i) {
                // Pick a random available room
                $room = $availableRooms->random();
                if (!$room) break;

                Tenant::factory()->create([
                    'room_id' => $room->id,
                    'status' => 'active',
                    'active' => true
                ]);

                // Update available rooms list
                $availableRooms = $rooms->filter(function($room) {
                    $occupants = Tenant::where('room_id', $room->id)->where('status', 'active')->count();
                    return $occupants < $room->capacity;
                });
            }
        }
    }
}
