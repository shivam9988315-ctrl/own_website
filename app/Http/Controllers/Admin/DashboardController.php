<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\ContactSubmission;
use App\Models\Page;
use App\Models\PortfolioItem;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'pages' => Page::count(),
                'services' => Service::count(),
                'portfolio' => PortfolioItem::count(),
                'posts' => BlogPost::count(),
                'contacts' => ContactSubmission::count(),
            ],
            'recentContacts' => ContactSubmission::latest()->limit(5)->get(),
        ]);
    }
}
