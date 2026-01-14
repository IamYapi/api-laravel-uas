<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomUnit extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'room_number',
        'is_active',
        'status',   // kalau kamu belum punya kolom status, boleh hapus baris ini
        'note',     // kalau kamu belum punya kolom note, boleh hapus baris ini
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // ✅ INI YANG BIKIN ERROR KAMU HILANG
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'room_unit_id');
    }
}
