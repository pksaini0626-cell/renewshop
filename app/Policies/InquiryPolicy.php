<?php

namespace App\Policies;

use App\Models\Inquiry;
use App\Models\User;

class InquiryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || ($user->isVendor() && $user->vendor_id !== null);
    }

    public function view(User $user, Inquiry $inquiry): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isVendor()
            && $user->vendor_id !== null
            && (int) $inquiry->vendor_id === (int) $user->vendor_id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Inquiry $inquiry): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Inquiry $inquiry): bool
    {
        return $user->isAdmin();
    }
}
