<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'name',
        'description',
        'event_date',
        'user_email',
        'contact_phone',
        'venue',
        'guest_count',
    ];

    public function getRoomLayoutJsonPath(): string
    {
        return "room-layouts/{$this->id}/layout.json";
    }

    public function getRoomLayoutImagePath(): string
    {
        return "room-layouts/{$this->id}/layout.png";
    }

    public function hasRoomLayout(): bool
    {
        return \Illuminate\Support\Facades\Storage::disk('public')->exists($this->getRoomLayoutJsonPath());
    }

    public function getRoomLayout(): ?array
    {
        if (!$this->hasRoomLayout()) {
            return null;
        }
        return json_decode(
            \Illuminate\Support\Facades\Storage::disk('public')->get($this->getRoomLayoutJsonPath()),
            true
        );
    }

    public function getRoomLayoutImageUrl(): ?string
    {
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($this->getRoomLayoutImagePath())) {
            return \Illuminate\Support\Facades\Storage::disk('public')->url($this->getRoomLayoutImagePath());
        }
        return null;
    }
}
