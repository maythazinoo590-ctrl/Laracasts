<?php

namespace App\Policies;

use App\Models\Idea;
use App\Models\User;

class IdeaPolicy
{
    // View own ideas
    public function view(User $user, Idea $idea): bool
    {
        return $idea->user_id === $user->id
            || $user->isAdmin();
    }

    // Create idea
    public function create(User $user): bool
    {
        return true;
    }

    // Edit own ideas
    public function edit(User $user, Idea $idea): bool
    {
        return $idea->user_id === $user->id
            || $user->isAdmin();
    }

    // Update own ideas
    public function update(User $user, Idea $idea): bool
    {
        return $idea->user_id === $user->id
            || $user->isAdmin();
    }

    // Delete own ideas
    public function delete(User $user, Idea $idea): bool
    {
        return $idea->user_id === $user->id
            || $user->isAdmin();
    }
}
