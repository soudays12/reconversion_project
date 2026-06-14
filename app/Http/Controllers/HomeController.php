<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Course;
use App\Models\Resource;
use App\Models\Appointment;
use App\Models\CourseEnrollment;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::active()->orderBy('sort_order')->get();
        
        $servicesByCategory = [
            'Reconversion' => Service::byCategory('Reconversion')->active()->get(),
            'Transition' => Service::byCategory('Transition')->active()->get(),
            'Développement' => Service::byCategory('Développement')->active()->get(),
            'Organismes' => Service::byCategory('Organismes')->active()->get()
        ];

        $upcomingCourses = Course::upcoming()->limit(6)->get();
        $resources = Resource::active()->limit(9)->get();

        return view('home', compact('services', 'servicesByCategory', 'upcomingCourses', 'resources'));
    }

    public function aboutUs()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function faq()
    {
        return view('faq');
    }

    public function howItWorks()
    {
        return view('how-it-works', [
            'stats' => [
                'courses'     => Course::active()->count(),
                'services'    => Service::active()->count(),
                'enrollments' => CourseEnrollment::count(),
                'resources'   => Resource::active()->count(),
            ],
        ]);
    }
}
