<?php

namespace App\Policies;

use App\Models\TempatMakan;
use App\Models\User;

class TempatMakanPolicy
{
    /**
     * Menentukan apakah pengguna dapat melihat pratinjau/detail pengelolaan tempat makan.
     */
    public function view(User $user, TempatMakan $tempatMakan): bool
    {
        return $user->isAdmin() || ($user->isPemilikToko() && $tempatMakan->user_id === $user->id);
    }

    /**
     * Menentukan apakah pengguna dapat membuat tempat makan baru.
     */
    public function create(User $user): bool
    {
        return $user->isPemilikToko();
    }

    /**
     * Menentukan apakah pengguna dapat mengubah tempat makan beserta galeri fotonya.
     */
    public function update(User $user, TempatMakan $tempatMakan): bool
    {
        return $user->isPemilikToko() && $tempatMakan->user_id === $user->id;
    }

    /**
     * Menentukan apakah pengguna dapat menghapus tempat makan miliknya.
     */
    public function delete(User $user, TempatMakan $tempatMakan): bool
    {
        return $user->isPemilikToko() && $tempatMakan->user_id === $user->id;
    }
}
