<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.contact');
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        ContactMessage::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'],
            'city' => trim($validated['city']),
            'topic' => $validated['interest'],
            'preferred_mode' => $validated['preferred_mode'],
            'message' => trim($validated['message']),
            'is_read' => false,
        ]);

        return redirect()
            ->route('contact')
            ->with('status', 'Thank you. Your enquiry has been submitted successfully.');
    }
}
