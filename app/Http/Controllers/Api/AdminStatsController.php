<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\RoomUnit;
use Illuminate\Http\Request;

class AdminStatsController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        // Booking stats
        $total = Booking::count();
        $pending = Booking::where('status', 'pending')->count();
        $confirmed = Booking::where('status', 'confirmed')->count();
        $paid = Booking::where('status', 'paid')->count();

        // Unit stats
        $unitActive = RoomUnit::where('is_active', 1)->count();
        $unitRenovation = RoomUnit::where('status', 'renovation')->count();

        return response()->json([
            'stats' => [
                'total_booking' => $total,
                'pending' => $pending,
                'confirmed' => $confirmed,
                'paid' => $paid,
                'unit_active' => $unitActive,
                'unit_renovation' => $unitRenovation,
            ]
        ]);
    }
}
