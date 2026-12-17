<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->string('status')->toString();

        return Inertia::render('admin/Bookings', [
            'bookings' => Booking::query()
                ->when(
                    in_array($status, Booking::STATUSES, true),
                    fn ($query) => $query->where('status', $status),
                )
                ->latest()
                ->paginate(12)
                ->withQueryString(),
            'statuses' => Booking::STATUSES,
            'filters' => ['status' => $status],
        ]);
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Booking::STATUSES)],
        ]);

        $booking->update($validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Booking marked as '.$booking->status.'.',
        ]);

        return back();
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Booking deleted.',
        ]);

        return back();
    }
}
