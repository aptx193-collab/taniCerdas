<?php

namespace App\Policies;

use App\Models\MusimTanam;
use App\Models\User;

class MusimTanamPolicy
{
    public function update(User $user, MusimTanam $musim): bool
    {
        return $musim->lahan->user_id === $user->id;
    }

    public function delete(User $user, MusimTanam $musim): bool
    {
        return $musim->lahan->user_id === $user->id;
    }
}