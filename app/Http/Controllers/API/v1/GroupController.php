<?php

namespace App\Http\Controllers\API\v1;

use App\Aspects\SyncUser;
use App\Aspects\Transactional;
use App\Http\Controllers\Controller;
use App\Models\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Group::class,'group');
    }

    public function index(Request $request): \Illuminate\Http\JsonResponse
    {
        $query = Group::with(['files', 'users', 'creator'])->paginate(10);

        return $this->okResponse($groups, 'Groups data retrieved successfully');
    }

    public function show(Request $request, Group $group): \Illuminate\Http\JsonResponse
    {
        return $this->okResponse($group, 'group data retrieved successfully');
    }

    #[SyncUser, Transactional]
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->validated();

        $group = Group::create($data);

        $group->users()->attach($request->user());

        return $this->createdResponse($group, 'group object saved successfully');
    }

    public function update(UpdateRequest $request, Group $group): \Illuminate\Http\JsonResponse
    {
        $data = $request->validated();

        $group->update($data);

        return $this->okResponse($group, 'group object updated successfully');
    }

    public function destroy(Request $request, Group $group): \Illuminate\Http\JsonResponse
    {
        $group->delete();

        return $this->noContentResponse('group object deleted successfully');
    }
    public function addUser(Request $request, Group $group, User $user): \Illuminate\Http\JsonResponse
    {

        $group->users()->attach($user);

        return $this->createdResponse($group, 'user added successfully to the group');
    }

    public function removeUser(Request $request, Group $group, User $user): \Illuminate\Http\JsonResponse
    {

        $group->users()->delete($user);

        return $this->noContentResponse('group user removed successfully');
    }
}
