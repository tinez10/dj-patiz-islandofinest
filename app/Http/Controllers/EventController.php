<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Inertia\Inertia;
use Inertia\Response;

class EventController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('public/Events', [
            'upcoming' => Event::query()->upcoming()->get(),
            'past' => Event::query()->past()->limit(9)->get(),
        ]);
    }

    public function show(Event $event): Response
    {
        return Inertia::render('public/EventShow', [
            'event' => $event,
            'related' => Event::query()
                ->upcoming()
                ->whereKeyNot($event->getKey())
                ->limit(3)
                ->get(),
        ]);
    }
}
