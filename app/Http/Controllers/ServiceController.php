<?php

namespace App\Http\Controllers;

use App\Models\Service;

class ServiceController extends Controller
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
        
        return view('services.index', compact('services', 'servicesByCategory'));
    }

    public function show(Service $service)
    {
        return view('services.show', compact('service'));
    }

    public function byCategory($category)
    {
        $services = Service::byCategory($category)->active()->get();
        return view('services.category', compact('services', 'category'));
    }
}
