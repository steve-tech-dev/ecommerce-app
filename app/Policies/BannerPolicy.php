<?php

namespace App\Policies;

use App\Models\User;

class BannerPolicy
{
    /**
     * Determine if the user can manage banners (admin only)
     */
    public function manageBanners(User $user): bool
    {
        return $user->is_admin === true;
    }
}
