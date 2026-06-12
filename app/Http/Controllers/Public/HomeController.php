<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\TourismPackage;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredPackages = TourismPackage::where('status', 'published')
            ->latest()
            ->take(3)
            ->get();
            
        return view('public.home', compact('featuredPackages'));
    }
}
