<?php

namespace App\Policies;

use App\Models\Lahan;
use App\Models\User;

class LahanPolicy
{
    public function update(User $user, Lahan $lahan): bool
    {
        return $lahan->user_id === $user->id;
    }

    public function delete(User $user, Lahan $lahan): bool
    {
        return $lahan->user_id === $user->id;
    }
}