<?php

namespace App\Policies;

use App\Models\SiteLink;
use App\Models\User;

class SiteLinkPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, SiteLink $siteLink): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, SiteLink $siteLink): bool
    {
        return false;
    }

    public function delete(User $user, SiteLink $siteLink): bool
    {
        return false;
    }
}
