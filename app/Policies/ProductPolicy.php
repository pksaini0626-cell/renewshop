<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || ($user->isVendor() && $user->vendor_id !== null);
    }

    public function view(User $user, Product $product): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isVendor()
            && $user->vendor_id !== null
            && (int) $product->vendor_id === (int) $user->vendor_id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || ($user->isVendor() && $user->vendor_id !== null);
    }

    public function update(User $user, Product $product): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isVendor()
            && $user->vendor_id !== null
            && (int) $product->vendor_id === (int) $user->vendor_id;
    }

    public function delete(User $user, Product $product): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isVendor()
            && $user->vendor_id !== null
            && (int) $product->vendor_id === (int) $user->vendor_id;
    }

    public function restore(User $user, Product $product): bool
    {
        return $this->delete($user, $product);
    }

    public function forceDelete(User $user, Product $product): bool
    {
        return $user->isAdmin();
    }
}
