<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $selectedService = $request->query('service') ?? $request->query('product') ?? $request->query('inquiry') ?? '';
        return view('pages.contact', compact('selectedService'));
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'service' => 'required|string',
            'message' => 'required|string|min:10',
            'privacy' => 'accepted',
        ], [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter a valid corporate email address.',
            'service.required' => 'Please select a service interest.',
            'message.min' => 'Please enter a detailed message (at least 10 characters).',
            'privacy.accepted' => 'You must agree to the Privacy Policy to submit your message.',
        ]);

        return redirect()->route('contact.index')->with('success', 'Thank you for contacting INFYNOSPARK TECHNOLOGIES. Our team will review your inquiry and get back to you within 24 hours.');
    }
}
