<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    // GET SEMUA KAMAR (UNTUK HOME & PESAN KAMAR)
    public function index()
    {
        return response()->json(Room::all());
    }

    // DETAIL KAMAR
    public function show($id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json(['message' => 'Kamar tidak ditemukan'], 404);
        }

        return response()->json($room);
    }

    // TAMBAH KAMAR (ADMIN)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'price' => 'required|numeric',
            'description' => 'nullable',
            'status' => 'required'
        ]);

        $room = Room::create($request->all());

        return response()->json([
            'message' => 'Kamar berhasil ditambahkan',
            'room' => $room
        ]);
    }

    // UPDATE KAMAR (ADMIN)
    public function update(Request $request, $id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json(['message' => 'Kamar tidak ditemukan'], 404);
        }

        $room->update($request->all());

        return response()->json([
            'message' => 'Kamar berhasil diupdate',
            'room' => $room
        ]);
    }

    // HAPUS KAMAR (ADMIN)
    public function destroy($id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json(['message' => 'Kamar tidak ditemukan'], 404);
        }

        $room->delete();

        return response()->json(['message' => 'Kamar berhasil dihapus']);
    }
}
