<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        Event::create([
            'name' => 'Majlis Perkahwinan Ali & Sarah',
            'description' => 'Kenduri kahwin di Dewan Serbaguna',
            'event_date' => now()->addDays(30),
            'user_email' => 'ali@example.com',
            'contact_phone' => '+60123456789',
            'venue' => 'Dewan Serbaguna, Shah Alam',
            'guest_count' => 300,
        ]);

        Event::create([
            'name' => 'Konvokesyen Universiti 2026',
            'description' => 'Majlis konvokesyen tahunan',
            'event_date' => now()->addDays(60),
            'user_email' => 'admin@university.edu.my',
            'contact_phone' => '+60111234567',
            'venue' => 'Dewan Utama, Universiti Malaya',
            'guest_count' => 1500,
        ]);

        Event::create([
            'name' => 'Seminar Teknologi AI',
            'description' => 'Seminar AI untuk usahawan',
            'event_date' => now()->addDays(14),
            'user_email' => 'tech@example.com',
            'contact_phone' => '+60139876543',
            'venue' => 'Hotel Hilton, KL',
            'guest_count' => 120,
        ]);

        Event::create([
            'name' => 'Pesta Makanan 2026',
            'event_date' => now()->addDays(45),
            'venue' => 'Dataran Merdeka, KL',
            'guest_count' => 5000,
        ]);
    }
}
