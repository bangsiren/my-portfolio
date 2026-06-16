<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return redirect()->to('/#contact');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $to = config('mail.contact_to');

        try {
            Mail::to($to)->send(new ContactMessageMail(
                name: $validated['name'],
                email: $validated['email'],
                contactSubject: $validated['subject'],
                body: $validated['message'],
            ));
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->to('/#contact')
                ->withInput()
                ->with('contact_error', __('contact.error'));
        }

        return redirect()
            ->to('/#contact')
            ->with('contact_success', __('contact.success'));
    }
}
