<?php

namespace App\Http\Controllers;

use App\Models\ContactSubmission;
use App\Models\SiteSetting;
use App\Mail\ContactSubmissionReceived;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        $data['locale'] = app()->getLocale();
        ContactSubmission::query()->create($data);

        $settings = SiteSetting::query()->first();
        if ($settings?->admin_notification_email) {
            Mail::to($settings->admin_notification_email)->send(new ContactSubmissionReceived($data));
        }

        return back()->with('success', 'Message sent successfully.');
    }
}
