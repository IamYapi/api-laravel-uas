<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;

class BookingSeeder extends Seeder
{
    public function run()
    {
        Booking::insert([
            [
                'user_id' => 2, // User Demo
                'room_id' => 1, // Standard Room
                'checkin' => now()->addDays(1),
                'checkout' => now()->addDays(3),
                'total_price' => 700000,
                'booking_code' => 'BK-' . strtoupper(uniqid()),
                'status' => 'confirmed',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
