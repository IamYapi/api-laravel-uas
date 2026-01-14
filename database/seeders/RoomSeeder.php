<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run()
    {
        Room::insert([
            [
                'name' => 'Standard Room',
                'type' => 'Standard',
                'price' => 350000,
                'description' => 'Kamar standar dengan fasilitas lengkap',
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Deluxe Room',
                'type' => 'Deluxe',
                'price' => 550000,
                'description' => 'Kamar deluxe dengan view terbaik',
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Suite Room',
                'type' => 'Suite',
                'price' => 850000,
                'description' => 'Kamar suite premium',
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
