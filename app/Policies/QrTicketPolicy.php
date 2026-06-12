<?php

namespace App\Policies;

use App\Models\QrTicket;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class QrTicketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isVillageAdmin();
    }

    public function view(User $user, QrTicket $ticket): bool
    {
        if ($user->isSuperAdmin()) return true;
        if ($user->isCustomer()) return $ticket->booking->customer_id === $user->id;
        if ($user->isVillageAdmin()) {
            return $ticket->booking->tourismPackage->created_by === $user->id;
        }
        return false;
    }

    public function scan(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isVillageAdmin();
    }
}
