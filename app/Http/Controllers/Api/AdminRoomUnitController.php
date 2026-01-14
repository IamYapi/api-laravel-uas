<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomUnit;
use Illuminate\Http\Request;

class AdminRoomUnitController extends Controller
{
    private function ensureAdmin(Request $request)
    {
        $u = $request->user();
        if (!$u || $u->role !== 'admin') {
            abort(response()->json(['message' => 'Forbidden'], 403));
        }
    }

    // LIST unit per room + counts
    public function index(Request $request)
    {
        $this->ensureAdmin($request);

        $request->validate([
            'room_id' => 'required|exists:rooms,id'
        ]);

        $units = RoomUnit::where('room_id', $request->room_id)
            ->orderByRaw('CAST(room_number AS UNSIGNED) ASC')
            ->get();

        $active = $units->where('is_active', true)->count();
        $inactive = $units->where('is_active', false)->count();
        $available = $units->where('is_active', true)->where('status', 'available')->count();
        $reno = $units->where('status', 'renovation')->count();

        return response()->json([
            'units' => $units,
            'counts' => [
                'total' => $units->count(),
                'active' => $active,
                'inactive' => $inactive,
                'available' => $available,
                'renovation' => $reno,
            ]
        ]);
    }

    // ADD STOCK: auto numbering (Standard 101+, Deluxe 201+, Suite 251+)
    public function addStock(Request $request)
    {
        $this->ensureAdmin($request);

        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'qty'     => 'required|integer|min:1|max:200'
        ]);

        $room = Room::findOrFail($request->room_id);

        // DETECT BASE
        $name = strtolower(($room->name ?? '') . ' ' . ($room->type ?? ''));
        $base = 100; // Standard => 101

        if (str_contains($name, 'deluxe')) $base = 200; // 201
        if (str_contains($name, 'suite'))  $base = 250; // 251

        // last existing room_number
        $last = RoomUnit::where('room_id', $room->id)
            ->selectRaw('MAX(CAST(room_number AS UNSIGNED)) as max_no')
            ->value('max_no');

        $next = $last ? ((int)$last + 1) : ($base + 1);

        $created = [];
        for ($i = 0; $i < (int)$request->qty; $i++) {
            $num = (string)($next + $i);

            $unit = RoomUnit::firstOrCreate(
                ['room_id' => $room->id, 'room_number' => $num],
                [
                    'is_active' => true,
                    'status' => 'available',
                    'note' => null
                ]
            );

            // kalau sudah ada tapi sebelumnya inactive/reno, biar dinormalin juga:
            $unit->is_active = true;
            $unit->status = 'available';
            $unit->note = null;
            $unit->save();

            $created[] = $unit;
        }

        return response()->json([
            'message' => 'Stok unit berhasil ditambah',
            'created' => $created
        ]);
    }

    // UPDATE unit: aktif/nonaktif + status renovasi + note
    public function update(Request $request, $id)
    {
        $this->ensureAdmin($request);

        $request->validate([
            'is_active' => 'nullable|boolean',
            'status'    => 'nullable|in:available,renovation',
            'note'      => 'nullable|string|max:255',
        ]);

        $unit = RoomUnit::findOrFail($id);

        if ($request->has('is_active')) $unit->is_active = (bool)$request->is_active;
        if ($request->has('status')) $unit->status = $request->status;
        if ($request->has('note')) $unit->note = $request->note;

        // kalau status renovation -> auto inactive biar konsisten
        if ($unit->status === 'renovation') {
            $unit->is_active = false;
        }

        // kalau available -> bisa aktif
        if ($unit->status === 'available' && $request->has('is_active') === false) {
            // no-op
        }

        $unit->save();

        return response()->json([
            'message' => 'Unit berhasil diupdate',
            'unit' => $unit
        ]);
    }

    // DELETE unit (kalau kamu bener-bener mau remove)
    public function destroy(Request $request, $id)
    {
        $this->ensureAdmin($request);

        $unit = RoomUnit::findOrFail($id);
        $unit->delete();

        return response()->json(['message' => 'Unit berhasil dihapus']);
    }
}
