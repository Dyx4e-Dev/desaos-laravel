<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\TourismPackage;
use App\Services\TourismPackageService;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    protected $packageService;

    public function __construct(TourismPackageService $packageService)
    {
        $this->packageService = $packageService;
    }

    public function index(Request $request)
    {
        $packages = $this->packageService->getPublicPackages($request->all());
        $categories = TourismPackage::where('status', 'published')->select('category')->distinct()->pluck('category');
        return view('public.packages.index', compact('packages', 'categories'));
    }

    public function show($slug)
    {
        $package = TourismPackage::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();
            
        $relatedPackages = TourismPackage::where('category', $package->category)
            ->where('id', '!=', $package->id)
            ->where('status', 'published')
            ->take(3)
            ->get();
            
        return view('public.packages.show', compact('package', 'relatedPackages'));
    }
}
