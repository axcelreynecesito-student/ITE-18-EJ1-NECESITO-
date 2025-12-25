<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        // Create exactly 10 rooms
        $rooms = [
            ['room_number'=>'101','monthly_rent'=>3500,'capacity'=>2,'notes'=>'Ground floor'],
            ['room_number'=>'102','monthly_rent'=>4200,'capacity'=>2,'notes'=>'Windowed'],
            ['room_number'=>'103','monthly_rent'=>3800,'capacity'=>1,'notes'=>'Near laundry'],
            ['room_number'=>'104','monthly_rent'=>3600,'capacity'=>1,'notes'=>'Quiet corner'],
            ['room_number'=>'201','monthly_rent'=>5000,'capacity'=>2,'notes'=>'Shared double'],
            ['room_number'=>'202','monthly_rent'=>4800,'capacity'=>2,'notes'=>'Twin beds'],
            ['room_number'=>'203','monthly_rent'=>5400,'capacity'=>2,'notes'=>'Balcony'],
            ['room_number'=>'204','monthly_rent'=>6000,'capacity'=>2,'notes'=>'Master room'],
            ['room_number'=>'301','monthly_rent'=>3200,'capacity'=>4,'notes'=>'Dorm style'],
            ['room_number'=>'302','monthly_rent'=>3000,'capacity'=>2,'notes'=>'Budget double'],
        ];

        foreach ($rooms as $r) {
            Room::updateOrCreate(['room_number'=>$r['room_number']], $r);
        }
    }
}
