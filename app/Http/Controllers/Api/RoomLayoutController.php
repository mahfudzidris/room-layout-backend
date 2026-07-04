<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomLayoutController extends Controller
{
    /**
     * Get room layout for an event.
     */
    public function show(Event $event)
    {
        return response()->json([
            'event' => [
                'id' => $event->id,
                'name' => $event->name,
                'description' => $event->description,
                'event_date' => $event->event_date,
                'venue' => $event->venue,
                'guest_count' => $event->guest_count,
            ],
            'layout' => $event->getRoomLayout(),
            'image_url' => $event->getRoomLayoutImageUrl(),
        ]);
    }

    /**
     * Save room layout for an event.
     * Expects multipart/form-data with:
     *   - layout_data (string, JSON)
     *   - layout_image (file, PNG, optional)
     */
    public function store(Request $request, Event $event)
    {
        $validated = $request->validate([
            'layout_data' => 'required|json',
            'layout_image' => 'nullable|image|mimes:png|max:5120', // 5MB max
        ]);

        $path = "room-layouts/{$event->id}";

        // Save JSON
        Storage::disk('public')->put(
            "{$path}/layout.json",
            $request->input('layout_data')
        );

        // Save PNG if provided
        if ($request->hasFile('layout_image')) {
            $request->file('layout_image')->storeAs($path, 'layout.png', 'public');
        }

        return response()->json([
            'status' => 'ok',
            'message' => 'Room layout saved successfully',
            'image_url' => $event->getRoomLayoutImageUrl(),
        ]);
    }

    /**
     * Delete room layout for an event.
     */
    public function destroy(Event $event)
    {
        $path = "room-layouts/{$event->id}";
        Storage::disk('public')->deleteDirectory($path);

        return response()->json([
            'status' => 'ok',
            'message' => 'Room layout deleted',
        ]);
    }

    /**
     * List all events (for testing/dropdown).
     */
    public function events()
    {
        return response()->json([
            'events' => Event::orderBy('event_date', 'desc')->get(['id', 'name', 'event_date', 'venue']),
        ]);
    }
}
