<?php

namespace App\Policies;

use App\Models\Item;
use App\Models\User;

class ItemPolicy
{
    /**
     * Staff, admin and super admin can view the inventory.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Item $item): bool
    {
        return true;
    }

    /**
     * Admin and super admin can add items.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Admin and super admin can edit items.
     */
    public function update(User $user, Item $item): bool
    {
        return $user->isAdmin();
    }

    /**
     * Only super admin can delete items.
     */
    public function delete(User $user, Item $item): bool
    {
        return $user->isSuperAdmin();
    }

    /**
     * Not used (no soft deletes), kept locked down.
     */
    public function restore(User $user, Item $item): bool
    {
        return $user->isSuperAdmin();
    }

    public function forceDelete(User $user, Item $item): bool
    {
        return $user->isSuperAdmin();
    }

    /**
     * Anyone can check out an item that is in stock.
     */
    public function checkout(User $user, Item $item): bool
    {
        return $item->status === 'in_stock';
    }

    /**
     * Staff can return only items they hold. Admins can return any checked-out item.
     */
    public function return(User $user, Item $item): bool
    {
        return $item->status === 'checked_out'
            && ($item->holder_id === $user->id || $user->isAdmin());
    }
}