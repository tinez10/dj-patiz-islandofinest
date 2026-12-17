<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class MessageController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/Messages', [
            'messages' => ContactMessage::query()->latest()->paginate(12),
            'unreadCount' => ContactMessage::query()->where('is_read', false)->count(),
        ]);
    }

    public function update(ContactMessage $message): RedirectResponse
    {
        $message->update(['is_read' => ! $message->is_read]);

        return back();
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Message deleted.',
        ]);

        return back();
    }
}
