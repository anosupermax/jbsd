<?php

namespace App\Http\Controllers;

use App\Mail\NewInquiry;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class InterestController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return redirect()->back()->withFragment('gallery');
        }

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^(?=(?:[^0-9]*[0-9]){7,})[0-9+()\-\s]{7,30}$/'],
            'title' => ['nullable', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:150'],
            'type' => ['nullable', 'in:image,video'],
        ]);

        $title = trim((string) ($validated['title'] ?? ''));
        $category = trim((string) ($validated['category'] ?? ''));

        $message = 'I am interested in this product or service.';

        if ($title !== '') {
            $message .= ' Item: '.$title.'.';
        }

        if ($category !== '') {
            $message .= ' Category: '.$category.'.';
        }

        $inquiry = Inquiry::create([
            'name' => 'Gallery interest',
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'service' => $category !== '' ? $category : ($title !== '' ? $title : 'Our Gallery'),
            'message' => $message,
        ]);

        try {
            Mail::to(config('site.primary_email'))->send(new NewInquiry($inquiry));
        } catch (Throwable $exception) {
            report($exception);
        }

        return redirect()
            ->back()
            ->withFragment('gallery')
            ->with('interest_status', 'Thank you — your interest has been received. A member of the JBSD team will contact you shortly.');
    }
}
