<?php

namespace App\Policies;

use App\Models\File;
use App\Models\Group;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class FilePolicy
{
    use HandlesAuthorization;

    protected array $resourceAbilityMap = ['index' => 'viewAny', 'show' => 'view',
        'store' => 'create', 'update' => 'update',
        'destroy' => 'delete', 'check' => 'check', 'free' => 'free', 'commit' => 'commit'];


    public function viewAny(User $user, Group $group)
    {
        return $user->groups->contains($group);
    }

    public function view(User $user, File $file)
    {
        return $user->groups->contains($file->group);
    }

    public function create(User $user, Group $group)
    {
        return $user->groups->contains($group);
    }

    public function update(User $user, File $file)
    {
        return $user->is($file->creator);
    }

    public function delete(User $user, File $file)
    {
        return $user->is($file->creator);
    }

    public function free(User $user, Group $group)
    {

    }

    public function commit(User $user,Group $group,File $file )
    {

    }

    public function check(User $user, Group $group)
    {

    }
}
