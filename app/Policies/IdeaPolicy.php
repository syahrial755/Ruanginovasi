<?php

namespace App\Policies;

use App\Models\Idea;
use App\Models\User;

class IdeaPolicy
{
    // Ide published terbuka untuk semua, selain itu hanya pemilik dan admin
    public function view(?User $user, Idea $idea): bool
    {
        return $idea->status === 'published'
            || ($user && ($user->isAdmin() || $user->id_user === $idea->id_user));
    }

    public function update(User $user, Idea $idea): bool
    {
        return $user->id_user === $idea->id_user;
    }

    public function delete(User $user, Idea $idea): bool
    {
        return $user->id_user === $idea->id_user;
    }

    // Suka, komentar, dan bookmark: Member pada ide published
    public function interaksi(User $user, Idea $idea): bool
    {
        return ! $user->isAdmin() && $idea->status === 'published';
    }

    // Kolaborasi dan laporan: tidak boleh pada ide sendiri
    public function ajukan(User $user, Idea $idea): bool
    {
        return $this->interaksi($user, $idea) && $user->id_user !== $idea->id_user;
    }
}
