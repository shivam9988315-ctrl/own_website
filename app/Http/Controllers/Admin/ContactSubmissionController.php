<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;

class ContactSubmissionController extends Controller
{
    public function index()
    {
        return view('admin.contact-submissions.index', [
            'items' => ContactSubmission::latest()->paginate(20),
        ]);
    }

    public function markRead(ContactSubmission $contactSubmission)
    {
        $contactSubmission->update(['is_read' => true]);
        return back()->with('success', 'Submission marked as read.');
    }
}
