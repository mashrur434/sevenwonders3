<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $state = $request->state;

        $events = Event::query()

            // show only upcoming events
            ->whereDate('event_date', '>=', now())

            // filter by state
            ->when($state && $state != 'ALL', function ($query) use ($state) {

                $query->where('state', $state);

            })

            // nearest upcoming events first
            ->orderBy('event_date', 'asc')

            ->get();

        return view('events', compact('events', 'state'));
    }
}