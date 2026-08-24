<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'servicesCount'     => Service::count(),
            'projectsCount'     => Project::count(),
            'testimonialsCount' => Testimonial::count(),
            'unreadMessages'    => ContactMessage::where('is_read', false)->count(),
            'recentMessages'    => ContactMessage::latest()->take(5)->get(),
        ]);
    }
}
