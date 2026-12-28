<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'messages' => ContactMessage::latest()->take(6)->get(),
            'unread' => ContactMessage::where('is_read', false)->count(),
            'total' => ContactMessage::count(),
            'counts' => [
                'projects' => Project::count(),
                'activeProjects' => Project::where('is_active', true)->count(),
                'services' => Service::count(),
                'articles' => Article::count(),
                'testimonials' => Testimonial::count(),
                'faqs' => Faq::count(),
                'partners' => Partner::count(),
            ],
        ]);
    }
}
