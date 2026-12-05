<?php

namespace App\Policies;

use App\Models\Item;
use App\Models\User;

class ItemPolicy
{
    // All roles can view inventory.
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Item $item): bool
    {
        return true;
    }

    // Admin and Super Admin can add items.
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    // Admin and Super Admin can edit items.
    public function update(User $user, Item $item): bool
    {
        return $user->isAdmin();
    }

    // Only Super Admin can delete items.
    public function delete(User $user, Item $item): bool
    {
        return $user->isSuperAdmin();
    }

    // Only Super Admin can restore or force-delete.
    public function restore(User $user, Item $item): bool
    {
        return $user->isSuperAdmin();
    }

    public function forceDelete(User $user, Item $item): bool
    {
        return $user->isSuperAdmin();
    }

    // All roles can add stock to existing items.
    public function stockIn(User $user, Item $item): bool
    {
        return true;
    }

    // All roles can deduct stock from existing items.
    public function stockOut(User $user, Item $item): bool
    {
        return true;
    }
}
