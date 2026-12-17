<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\NewsletterSubscriber;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'pendingBookings' => Booking::query()->where('status', 'pending')->count(),
                'unreadMessages' => ContactMessage::query()->where('is_read', false)->count(),
                'subscribers' => NewsletterSubscriber::query()->where('is_active', true)->count(),
                'upcomingEvents' => Event::query()->upcoming()->count(),
            ],
            'recentBookings' => Booking::query()->latest()->limit(5)->get(),
            'recentMessages' => ContactMessage::query()->latest()->limit(5)->get(),
            'nextEvents' => Event::query()->upcoming()->limit(3)->get(),
        ]);
    }
}
