<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class BookingController extends Controller
{
    // USER: CREATE
    public function store(Request $request)
    {
        $request->validate([
            'room_id'  => 'required|exists:rooms,id',
            'checkin'  => 'required|date',
            'checkout' => 'required|date|after:checkin',
        ]);

        $user = $request->user();
        $room = Room::findOrFail($request->room_id);

        $days = (strtotime($request->checkout) - strtotime($request->checkin)) / 86400;
        if ($days <= 0) $days = 1;
        $total = $days * $room->price;

        // ====== cari unit yang available ======
        $unitQuery = RoomUnit::query()
            ->where('room_id', $room->id)
            ->where('is_active', true);

        // kalau tabel room_units punya kolom status, pakai juga
        if (Schema::hasColumn('room_units', 'status')) {
            $unitQuery->where('status', 'available');
        }

        // unit tidak boleh dipakai booking lain yang tanggalnya overlap
        $unitQuery->whereDoesntHave('bookings', function ($q) use ($request) {
            $q->whereNotIn('status', ['cancelled', 'expired'])
              ->where(function ($qq) use ($request) {
                  // overlap rule: existing.checkin < new.checkout AND existing.checkout > new.checkin
                  $qq->where('checkin', '<', $request->checkout)
                     ->where('checkout', '>', $request->checkin);
              });
        });

        // ambil unit paling kecil nomor nya dulu (rapi)
        $unit = $unitQuery->orderBy('room_number', 'asc')->first();

        if (!$unit) {
            return response()->json([
                'message' => 'Unit kamar belum tersedia / semua unit sedang renovasi. Hubungi admin.'
            ], 422);
        }

        // ====== buat booking + isi room_unit_id ======
        $booking = Booking::create([
            'booking_code' => 'BK-' . strtoupper(Str::random(8)),
            'user_id'      => $user->id,
            'room_id'      => $room->id,
            'room_unit_id' => $unit->id,  // ✅ ini yang bikin unit muncul
            'checkin'      => $request->checkin,
            'checkout'     => $request->checkout,
            'total_price'  => $total,
            'status'       => 'pending'
        ]);

        // load relasi buat frontend/admin
        $booking->load(['room', 'user', 'roomUnit']);

        return response()->json([
            'message' => 'Booking berhasil',
            'booking' => $booking
        ]);
    }

    // USER: MY BOOKINGS
    public function myBookings(Request $request)
    {
        $user = $request->user();

        $bookings = Booking::with(['room', 'roomUnit'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return response()->json(['bookings' => $bookings]);
    }

    // USER/ADMIN: DETAIL
    public function showByCode(Request $request, $booking_code)
    {
        $user = $request->user();

        $booking = Booking::with(['room', 'user', 'roomUnit'])
            ->where('booking_code', $booking_code)
            ->firstOrFail();

        if ($user->role !== 'admin' && $booking->user_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return response()->json(['booking' => $booking]);
    }

    // ADMIN: ALL
    public function allBookings(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $bookings = Booking::with(['user', 'room', 'roomUnit'])
            ->latest()
            ->get();

        return response()->json(['bookings' => $bookings]);
    }

    // ADMIN: UPDATE STATUS
    public function updateStatus(Request $request, $id)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $request->validate([
            'status' => 'required|in:pending,confirmed,paid,cancelled,expired'
        ]);

        $booking = Booking::findOrFail($id);
        $booking->status = $request->status;
        $booking->save();

        $booking->load(['user', 'room', 'roomUnit']);

        return response()->json([
            'message' => 'Status berhasil diubah',
            'booking' => $booking
        ]);
    }
}
