<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class GroupPolicy
{
    use HandlesAuthorization;

    protected  $resourceAbilityMap=['index' => 'viewAny', 'show' => 'view',
             'update' => 'update',
            'destroy' => 'delete',
            'addUser' => 'addUser', 'removeUser' => 'removeUser'];
    
    public function viewAny(User $user)
    {
        return $user->groups()->exists();
    }

    public function view(User $user, Group $group)
    {
        return $group->users()->contains($user);
    }


    public function update(User $user, Group $group)
    {
        return $user->is($group->creator);

    }

    public function delete(User $user, Group $group)
    {
        return $user->is($group->creator);
    }

    public function addUser(User $user, Group $group)
    {
        return $user->is($group->creator);
    }

    public function removeUser(User $user, Group $group)
    {
        return $user->is($group->creator);
    }
}
