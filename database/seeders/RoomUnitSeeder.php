<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;
use App\Models\RoomUnit;

class RoomUnitSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = Room::all();

        foreach ($rooms as $room) {
            $base = $room->id * 100; // 1xx, 2xx, 3xx

            for ($i=1; $i<=5; $i++) {
                RoomUnit::firstOrCreate([
                    'room_id' => $room->id,
                    'room_number' => (string)($base + $i),
                ], [
                    'is_active' => true,
                ]);
            }
        }
    }
}
