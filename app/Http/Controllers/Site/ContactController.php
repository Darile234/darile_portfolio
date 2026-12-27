<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\ContactRequest;
use App\Models\ContactMessage;
use App\Support\SafeUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('site.contact');
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $success = 'Thank you — your message has been sent. I will get back to you as soon as possible.';
        $redirect = redirect()->to(Str::before(SafeUrl::previous(route('contact.create')), '#').'#contact');

        // Bots get the same response as humans, but nothing is stored.
        if ($request->isSpam()) {
            return $redirect->with('contact_success', $success);
        }

        ContactMessage::create([
            'name' => $request->string('name')->trim()->value(),
            'email' => Str::lower($request->string('email')->trim()->value()),
            'subject' => $request->string('subject')->trim()->value(),
            'message' => $request->string('message')->trim()->value(),
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 490, ''),
        ]);

        return $redirect->with('contact_success', $success);
    }
}
