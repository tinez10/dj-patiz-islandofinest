<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNewsletterRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class NewsletterController extends Controller
{
    public function store(StoreNewsletterRequest $request): RedirectResponse
    {
        NewsletterSubscriber::query()->updateOrCreate(
            ['email' => $request->validated('email')],
            ['is_active' => true],
        );

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "You're on the list. Fresh mixes and event drops coming your way.",
        ]);

        return back();
    }
}
