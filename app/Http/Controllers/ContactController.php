<?php

namespace App\Http\Controllers;

use App\Mail\NewInquiry;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return redirect()->to(route('contact').'#enquiry-form');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^(?=(?:[^0-9]*[0-9]){7,})[0-9+()\-\s]{7,30}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'service' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $inquiry = Inquiry::create($validated);

        try {
            Mail::to(config('site.primary_email'))->send(new NewInquiry($inquiry));
        } catch (Throwable $exception) {
            report($exception);
        }

        return redirect()
            ->to(route('contact').'#enquiry-form')
            ->with('status', 'Thank you — your enquiry has been received. A member of the JBSD team will contact you shortly.');
    }
}
