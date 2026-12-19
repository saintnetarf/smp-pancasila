<?php

namespace App\Policies;

use App\Models\HeroSlide;
use App\Models\User;

class HeroSlidePolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, HeroSlide $heroSlide): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, HeroSlide $heroSlide): bool
    {
        return false;
    }

    public function delete(User $user, HeroSlide $heroSlide): bool
    {
        return false;
    }
}
