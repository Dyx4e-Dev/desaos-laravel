<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BookingPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isVillageAdmin();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Booking $booking): bool
    {
        if ($user->isSuperAdmin()) return true;
        if ($user->isCustomer()) return $booking->customer_id === $user->id;
        if ($user->isVillageAdmin()) {
            return $booking->tourismPackage->created_by === $user->id;
        }
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isCustomer();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Booking $booking): bool
    {
        if ($user->isSuperAdmin()) return true;
        if ($user->isVillageAdmin()) {
            return $booking->tourismPackage->created_by === $user->id;
        }
        return false;
    }
}
