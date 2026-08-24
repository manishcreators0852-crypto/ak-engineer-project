<?php

namespace Database\Seeders;

use App\Models\FounderProfile;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Admin user (login: admin@akengineerservices.com / password: Change@123) ---
        User::firstOrCreate(
            ['email' => 'admin@akengineerservices.com'],
            [
                'name' => 'Dharmendra Kumar Gautam',
                'password' => Hash::make('Change@123'),
            ]
        );

        // --- Founder profile ---
        FounderProfile::updateOrCreate(['id' => 1], [
            'name' => 'Mr. Dharmendra Kumar Gautam',
            'designation' => 'Founder & Chief Electrical Engineer',
            'qualification' => 'B.Tech, MBA',
            'experience' => '25+ Years',
            'short_bio' => 'Electrical Engineering me 25 saal se zyada anubhav ke sath, Mr. Dharmendra Kumar Gautam ne AK Engineer & Services ki sthapna quality, reliability aur customer satisfaction ke vision ke sath ki.',
            'full_bio' => "Mr. Dharmendra Kumar Gautam ek anubhavi Electrical Engineer hain jinke paas 25+ saal ka industry experience hai. Unhone apna B.Tech Electrical Engineering me kiya aur aage Management skills ko mazboot karne ke liye MBA bhi kiya.\n\nApne career ke dauran unhone industrial, commercial aur residential electrical projects par kaam kiya hai — jisme electrical installation, panel design, maintenance, aur power backup solutions shamil hain. Unka gyaan aur commitment AK Engineer & Services ko ek trusted naam banata hai.",
            'email' => 'dharmendra@akengineerservices.com',
            'phone' => '+91-98XXXXXXXX',
            'achievements' => [
                '25+ years electrical engineering experience',
                'B.Tech & MBA qualified professional',
                '500+ successful projects completed',
                'Expert in industrial & residential electrical systems',
            ],
            'expertise_areas' => [
                'Electrical Installation & Wiring',
                'Industrial Maintenance',
                'Solar Power Solutions',
                'Panel Design & Circuit Planning',
                'Project & Team Management',
            ],
        ]);

        // --- Services ---
        $services = [
            [
                'title' => 'Electrical Installation & Wiring',
                'icon' => 'bi-plug-fill',
                'short_description' => 'Ghar, office aur industrial premises ke liye safe aur reliable electrical wiring services.',
                'description' => 'Hum residential, commercial aur industrial properties ke liye complete electrical wiring aur installation services pradan karte hain, sabhi safety standards ko follow karte hue.',
            ],
            [
                'title' => 'Industrial Electrical Maintenance',
                'icon' => 'bi-gear-fill',
                'short_description' => 'Factories aur plants ke liye preventive aur breakdown maintenance services.',
                'description' => 'Regular maintenance schedules se hum aapke industrial electrical equipment ki lifespan badhate hain aur unexpected downtime ko kam karte hain.',
            ],
            [
                'title' => 'Solar Panel Installation',
                'icon' => 'bi-brightness-high-fill',
                'short_description' => 'On-grid aur off-grid solar solutions jo bijli bill kam karte hain.',
                'description' => 'Hum residential aur commercial rooftops ke liye solar panel installation aur maintenance ki complete service dete hain.',
            ],
            [
                'title' => 'Electrical Panel & Circuit Design',
                'icon' => 'bi-diagram-3-fill',
                'short_description' => 'Custom electrical panel design jo efficiency aur safety dono ensure kare.',
                'description' => 'Load calculation se lekar panel fabrication tak, hum aapki requirement ke hisaab se electrical panels design karte hain.',
            ],
            [
                'title' => 'Power Backup Solutions (UPS/Generator)',
                'icon' => 'bi-battery-charging',
                'short_description' => 'Uninterrupted power supply ke liye UPS aur generator installation.',
                'description' => 'Hum aapke business ke liye sahi capacity ka power backup solution suggest karke uski installation aur maintenance karte hain.',
            ],
            [
                'title' => 'Electrical Safety Audits',
                'icon' => 'bi-shield-check',
                'short_description' => 'Detailed inspection jo potential electrical hazards ko identify kare.',
                'description' => 'Hamari safety audit service aapke premises ki electrical system ko thoroughly check karti hai aur ek detailed report deti hai.',
            ],
        ];

        foreach ($services as $index => $service) {
            Service::updateOrCreate(
                ['slug' => Str::slug($service['title'])],
                array_merge($service, [
                    'slug' => Str::slug($service['title']),
                    'sort_order' => $index,
                    'is_active' => true,
                ])
            );
        }

        // --- Testimonials ---
        $testimonials = [
            ['client_name' => 'Rajesh Sharma', 'client_designation' => 'Factory Owner, Jaipur', 'message' => 'AK Engineer & Services ne hamari factory ki poori electrical wiring bahut professional tareeke se ki. Kaam samay par aur quality bahut acchi thi.', 'rating' => 5],
            ['client_name' => 'Sunita Verma', 'client_designation' => 'Homeowner', 'message' => 'Solar panel installation ka experience bahut accha raha. Team knowledgeable aur cooperative thi.', 'rating' => 5],
            ['client_name' => 'Amit Singhal', 'client_designation' => 'Business Owner', 'message' => 'Power backup solution lagane ke baad hamare office me ab koi power issue nahi hota. Highly recommended!', 'rating' => 5],
        ];

        foreach ($testimonials as $index => $t) {
            Testimonial::updateOrCreate(
                ['client_name' => $t['client_name']],
                array_merge($t, ['sort_order' => $index, 'is_active' => true])
            );
        }

        // --- Site settings ---
        $settings = [
            'site_name' => 'AK Engineer & Services',
            'tagline' => 'Trusted Electrical Engineering Solutions',
            'hero_heading' => 'Reliable Electrical Engineering Solutions',
            'hero_subheading' => '25+ saal ke experience ke sath ghar, office aur industry ke liye safe aur professional electrical services.',
            'about_text' => 'AK Engineer & Services ek trusted electrical engineering firm hai jiski sthapna Mr. Dharmendra Kumar Gautam ne ki, jinke paas 25+ saal ka industry experience hai. Hum installation se lekar maintenance tak, har tarah ki electrical solution pradan karte hain.',
            'phone' => '+91-98XXXXXXXX',
            'whatsapp' => '+91-98XXXXXXXX',
            'email' => 'info@akengineerservices.com',
            'address' => 'Jaipur, Rajasthan, India',
            'years_experience' => '25+',
            'projects_completed' => '500+',
            'happy_clients' => '300+',
            'business_hours' => 'Mon - Sat: 9:00 AM - 7:00 PM',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::set($key, $value);
        }
    }
}
