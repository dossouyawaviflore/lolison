<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactMessage::create($validated);

        AdminNotification::create([
            'type' => 'contact',
            'message' => 'Nouveau message de ' . $validated['name'] . ' (' . $validated['email'] . ')',
            'link' => route('admin.dashboard'),
        ]);

        return redirect()
            ->route('home')
            ->with('success', 'Merci ! Votre message a bien été envoyé à LOLI\'SON GLOBAL.')
            ->withFragment('contact');
    }
}
