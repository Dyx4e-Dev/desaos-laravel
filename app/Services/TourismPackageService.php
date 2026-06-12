<?php

namespace App\Services;

use App\Models\TourismPackage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TourismPackageService
{
    public function getAdminPackages($user, $filters = [])
    {
        $query = TourismPackage::query()->withTrashed();

        if ($user->isVillageAdmin()) {
            $query->where('created_by', $user->id);
        }

        if (isset($filters['search']) && $filters['search']) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        if (isset($filters['status']) && $filters['status']) {
            if ($filters['status'] === 'trashed') {
                $query->onlyTrashed();
            } else {
                $query->where('status', $filters['status'])->whereNull('deleted_at');
            }
        }

        return $query->latest()->paginate(10);
    }

    public function getPublicPackages($filters = [])
    {
        $query = TourismPackage::query()->where('status', 'published');

        if (isset($filters['search']) && $filters['search']) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('location', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (isset($filters['category']) && $filters['category']) {
            $query->where('category', $filters['category']);
        }

        return $query->latest()->paginate(12);
    }

    public function store(array $data, $imageFile, $user)
    {
        $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
        $data['created_by'] = $user->id;

        if ($imageFile) {
            $data['cover_image'] = $this->uploadImage($imageFile);
        }

        return TourismPackage::create($data);
    }

    public function update(TourismPackage $package, array $data, $imageFile = null)
    {
        if (isset($data['name']) && $data['name'] !== $package->name) {
            $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
        }

        if ($imageFile) {
            if ($package->cover_image) {
                Storage::disk('public')->delete($package->cover_image);
            }
            $data['cover_image'] = $this->uploadImage($imageFile);
        }

        $package->update($data);
        return $package;
    }

    public function delete(TourismPackage $package)
    {
        return $package->delete();
    }

    public function restore($id)
    {
        $package = TourismPackage::withTrashed()->findOrFail($id);
        return $package->restore();
    }

    private function uploadImage($file)
    {
        return $file->store('packages', 'public');
    }
}
