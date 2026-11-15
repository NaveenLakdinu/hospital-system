<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClinicRoom;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Store a newly created consultation room.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number'  => ['required', 'string', 'max:50', 'unique:clinic_rooms,room_number'],
            'name'         => ['required', 'string', 'max:255'],
            'floor'        => ['nullable', 'string', 'max:100'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        ClinicRoom::create([
            'room_number'  => $validated['room_number'],
            'name'         => $validated['name'],
            'floor'        => $validated['floor'] ?? null,
            'is_available' => $request->has('is_available') ? $request->boolean('is_available') : true,
        ]);

        return redirect()->route('admin.settings.index', ['tab' => 'rooms'])
            ->with('success', "Consultation room '{$validated['room_number']}' added successfully.");
    }

    /**
     * Toggle room availability status.
     */
    public function toggle(ClinicRoom $room)
    {
        $room->update([
            'is_available' => !$room->is_available,
        ]);

        $statusText = $room->is_available ? 'marked as available' : 'marked as under maintenance';

        return redirect()->route('admin.settings.index', ['tab' => 'rooms'])
            ->with('success', "Room '{$room->room_number}' {$statusText}.");
    }

    /**
     * Remove the specified room from storage.
     */
    public function destroy(ClinicRoom $room)
    {
        $number = $room->room_number;
        $room->delete();

        return redirect()->route('admin.settings.index', ['tab' => 'rooms'])
            ->with('success', "Consultation room '{$number}' removed successfully.");
    }
}
