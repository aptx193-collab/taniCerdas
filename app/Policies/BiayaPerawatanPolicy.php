<?php

namespace App\Policies;

use App\Models\BiayaPerawatan;
use App\Models\User;

class BiayaPerawatanPolicy
{
    public function update(User $user, BiayaPerawatan $biaya): bool
    {
        return $biaya->musim->lahan->user_id === $user->id;
    }

    /** Biaya otomatis (sewa lahan dari musim tanam) hanya boleh diubah, tidak dihapus. */
    public function delete(User $user, BiayaPerawatan $biaya): bool
    {
        return $this->update($user, $biaya) && $biaya->sumber_input !== 'otomatis';
    }
}