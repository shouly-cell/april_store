<?php
namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Str;

class EventTracker
{
    /** Visitor id stays the same after login (session()->regenerate keeps data). */
    public static function visitorId(): string
    {
        if (!session()->has('visitor_id')) {
            session(['visitor_id' => (string) Str::uuid()]);
        }
        return session('visitor_id');
    }

    public static function track(string $name, array $properties = []): void
    {
        Event::create([
            'user_id'    => auth()->id(),
            'session_id' => self::visitorId(),
            'event_name' => $name,
            'properties' => $properties ?: null,
        ]);
    }
}
