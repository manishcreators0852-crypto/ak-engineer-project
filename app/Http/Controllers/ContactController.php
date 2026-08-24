<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:150'],
            'phone'   => ['nullable', 'string', 'max:20'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactMessage::create($data);

        // Optional: mail notification to admin (configure MAIL_* in .env)
        // Mail::raw($data['message'], function ($m) use ($data) {
        //     $m->to(config('mail.contact_to', 'info@akengineerservices.com'))
        //       ->subject('New Enquiry: ' . ($data['subject'] ?? 'Website Contact Form'));
        // });

        return back()->with('success', 'Aapka message safaltapoorvak bhej diya gaya hai! Hum jald hi aapse sampark karenge.');
    }
}
