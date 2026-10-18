<?php

namespace App\Policies;

use App\Models\Panen;
use App\Models\User;

class PanenPolicy
{
    public function update(User $user, Panen $panen): bool
    {
        return $panen->musim->lahan->user_id === $user->id;
    }

    public function delete(User $user, Panen $panen): bool
    {
        return $this->update($user, $panen);
    }
}