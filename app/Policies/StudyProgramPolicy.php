<?php

namespace App\Policies;

use App\Models\StudyProgram;
use App\Models\User;

class StudyProgramPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, StudyProgram $studyProgram): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, StudyProgram $studyProgram): bool
    {
        return false;
    }

    public function delete(User $user, StudyProgram $studyProgram): bool
    {
        return false;
    }
}
