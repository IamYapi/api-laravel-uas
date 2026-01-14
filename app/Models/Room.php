<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'price',
        'description',
        'status'
    ];

    // RELASI: 1 KAMAR BISA PUNYA BANYAK BOOKING
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function units()
    {
        return $this->hasMany(\App\Models\RoomUnit::class);
    }
}
