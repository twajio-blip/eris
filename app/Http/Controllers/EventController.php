<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $query = Event::where('STATUS', 'active');

        if ($request->filled('q')) {
            $term = $request->string('q')->trim();
            $query->where(function ($q) use ($term) {
                $q->where('TITLE', 'like', "%{$term}%")
                    ->orWhere('SUMMARY', 'like', "%{$term}%")
                    ->orWhere('CATEGORY', 'like', "%{$term}%")
                    ->orWhere('LOCATION', 'like', "%{$term}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('CATEGORY', $request->string('category')->trim());
        }

        $events = $query
            ->orderByDesc('EVENT_DATE')
            ->orderByDesc('CREATED_AT')
            ->orderByDesc('EVENTID')
            ->paginate(9)
            ->withQueryString();

        $categories = Event::where('STATUS', 'active')
            ->whereNotNull('CATEGORY')
            ->where('CATEGORY', '!=', '')
            ->distinct()
            ->orderBy('CATEGORY')
            ->pluck('CATEGORY');

        return view('events.index', compact('events', 'categories'));
    }

    public function show(Event $event): View
    {
        abort_unless($event->STATUS === 'active', 404);

        $relatedEvents = Event::where('STATUS', 'active')
            ->where('EVENTID', '!=', $event->EVENTID)
            ->orderByDesc('EVENT_DATE')
            ->orderByDesc('EVENTID')
            ->limit(3)
            ->get();

        return view('events.show', compact('event', 'relatedEvents'));
    }
}
