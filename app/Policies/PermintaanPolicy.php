<?php

namespace App\Policies;

use App\Models\Permintaan;
use App\Models\User;

class PermintaanPolicy
{
    public function create(User $user): bool
    {
        return $user->role === 'pemohon';
    }

    public function view(User $user, Permintaan $permintaan): bool
    {
        return $user->role === 'admin' || $user->id === $permintaan->user_id;
    }

    public function putuskan(User $user, Permintaan $permintaan): bool
    {
        return $user->role === 'admin' && $permintaan->status === 'menunggu';
    }

    public function delete(User $user, Permintaan $permintaan): bool
    {
        return $user->role === 'pemohon' && $user->id === $permintaan->user_id
            && $permintaan->status === 'menunggu';
    }
}
