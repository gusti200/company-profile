<?php

namespace App\Http\Controllers;

use App\Models\Service;

class ServiceController extends Controller
{
    
    public function home()
    {
        $featured = Service::where('is_featured', true)->take(3)->get();
        return view('home', compact('featured'));
    }

    
    public function index()
    {
        $services = Service::orderBy('id')->get();
        return view('services.index', compact('services'));
    }
}
