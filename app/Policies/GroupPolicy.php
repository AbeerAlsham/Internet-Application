<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class GroupPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->groups()->exists();
    }

    public function view(User $user, Group $group)
    {
        return $group->members()->where('user_id', $user->id)->exists();
    }

    public function manage(User $user, Group $group)
    {
        return $user->is($group->creator);
    }

    public function storeFile(?User $user, Group $group)
    {
        return $user->groups->contains($group);
    }
}
