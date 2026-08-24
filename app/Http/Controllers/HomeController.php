<?php

namespace App\Http\Controllers;

use App\Models\FounderProfile;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'services'     => Service::active()->take(6)->get(),
            'testimonials' => Testimonial::active()->take(6)->get(),
            'projects'     => Project::active()->take(6)->get(),
            'founder'      => FounderProfile::instance(),
        ]);
    }

    public function about()
    {
        return view('about', [
            'founder' => FounderProfile::instance(),
        ]);
    }

    public function services()
    {
        return view('services', [
            'services' => Service::active()->get(),
        ]);
    }

    public function serviceDetail(Service $service)
    {
        abort_unless($service->is_active, 404);

        return view('service-detail', compact('service'));
    }

    public function founderProfile()
    {
        return view('founder-profile', [
            'founder' => FounderProfile::instance(),
        ]);
    }

    public function projects()
    {
        return view('projects', [
            'projects' => Project::active()->get(),
        ]);
    }

    public function contact()
    {
        return view('contact');
    }
}
