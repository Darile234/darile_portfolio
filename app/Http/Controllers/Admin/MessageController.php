<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $filter = in_array($request->query('filter'), ['unread', 'read'], true) ? $request->query('filter') : null;
        $search = mb_substr((string) $request->query('q'), 0, 100);

        $messages = ContactMessage::query()
            ->search($search)
            ->when($filter === 'unread', fn ($q) => $q->unread())
            ->when($filter === 'read', fn ($q) => $q->read())
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.messages.index', [
            'messages' => $messages,
            'filter' => $filter,
            'search' => $search,
            'counts' => [
                'all' => ContactMessage::count(),
                'unread' => ContactMessage::unread()->count(),
            ],
        ]);
    }

    public function show(ContactMessage $message): View
    {
        $message->markAsRead();

        return view('admin.messages.show', compact('message'));
    }

    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $request->validate(['read' => ['required', 'boolean']]);

        $request->boolean('read') ? $message->markAsRead() : $message->markAsUnread();

        return $request->boolean('read')
            ? back()->with('success', 'Marked as read.')
            : redirect()->route('admin.messages.index')->with('success', 'Marked as unread.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $from = $message->name;
        $message->delete();
        Activity::record('deleted', "Deleted a message from {$from}");

        return redirect()->route('admin.messages.index')->with('success', 'Message deleted.');
    }
}
