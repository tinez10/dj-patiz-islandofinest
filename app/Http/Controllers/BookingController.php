<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    public const EVENT_TYPES = [
        'Club Night',
        'Wedding Reception',
        'Corporate Event',
        'Private Party',
        'Festival',
        'Brand Activation',
        'Radio / Podcast Guest',
        'Other',
    ];

    public function index(): Response
    {
        return Inertia::render('public/Booking', [
            'eventTypes' => self::EVENT_TYPES,
        ]);
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        Booking::query()->create([
            ...$request->validated(),
            'status' => 'pending',
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Booking request received. DJ Patiz will get back to you within 24 hours.',
        ]);

        return to_route('booking.index');
    }
}
