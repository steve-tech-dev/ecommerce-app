<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /**
     * Determine if the user can manage products (admin only)
     */
    public function manageProducts(User $user): bool
    {
        return $user->is_admin === true;
    }
}
