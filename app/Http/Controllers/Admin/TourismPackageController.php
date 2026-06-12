<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourismPackage;
use App\Http\Requests\StoreTourismPackageRequest;
use App\Http\Requests\UpdateTourismPackageRequest;
use App\Services\TourismPackageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TourismPackageController extends Controller
{
    use AuthorizesRequests;

    protected $packageService;

    public function __construct(TourismPackageService $packageService)
    {
        $this->packageService = $packageService;
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', TourismPackage::class);
        $packages = $this->packageService->getAdminPackages(Auth::user(), $request->all());
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        $this->authorize('create', TourismPackage::class);
        return view('admin.packages.create');
    }

    public function store(StoreTourismPackageRequest $request)
    {
        $this->packageService->store(
            $request->validated(), 
            $request->file('cover_image'),
            Auth::user()
        );

        return redirect()->route('admin.packages.index')->with('success', 'Package created successfully.');
    }

    public function show(TourismPackage $package)
    {
        $this->authorize('view', $package);
        return view('admin.packages.show', compact('package'));
    }

    public function edit(TourismPackage $package)
    {
        $this->authorize('update', $package);
        return view('admin.packages.edit', compact('package'));
    }

    public function update(UpdateTourismPackageRequest $request, TourismPackage $package)
    {
        $this->packageService->update(
            $package,
            $request->validated(),
            $request->file('cover_image')
        );

        return redirect()->route('admin.packages.index')->with('success', 'Package updated successfully.');
    }

    public function destroy(TourismPackage $package)
    {
        $this->authorize('delete', $package);
        $this->packageService->delete($package);
        
        return redirect()->route('admin.packages.index')->with('success', 'Package archived successfully.');
    }

    public function restore($id)
    {
        $package = TourismPackage::withTrashed()->findOrFail($id);
        $this->authorize('restore', $package);
        
        $this->packageService->restore($id);
        
        return redirect()->route('admin.packages.index')->with('success', 'Package restored successfully.');
    }
}
