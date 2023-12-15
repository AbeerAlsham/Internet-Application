<?php

namespace App\Http\Controllers\API\v1;

use App\Aspects\SyncUser;
use App\Aspects\Transactional;
use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GroupController extends Controller
{

    public function index(Request $request): \Illuminate\Http\JsonResponse
    {
//        $this->authorize('viewAny');
        $groups = Group::ofUser(auth()->id())->get();

//        $groups = Group::ofUser(auth('sanctum')->user()->id)->get();

        return $this->okResponse($groups, 'Groups retrieved successfully');
    }

    public function show(Request $request, Group $group): \Illuminate\Http\JsonResponse
    {
        return $this->okResponse($group->audits()->get(), 'good');
        $this->authorize('view', $group);
        return $this->okResponse(['group' => $group, 'members' => $group->members], 'group data retrieved successfully');
    }

    #[SyncUser, Transactional]
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $request['user_id'] = auth('sanctum')->user()->id;
        $group = Group::create($request->all());
        $group->members()->attach(auth('sanctum')->user());

        return $this->createdResponse($group, 'group object saved successfully');
    }

    public function update(Request $request, Group $group): \Illuminate\Http\JsonResponse
    {
        $this->authorize('manage', $group);
        $group->update($request->all());

        return $this->okResponse($group, 'group object updated successfully');
    }

    public function destroy(Request $request, Group $group): \Illuminate\Http\JsonResponse
    {
        $this->authorize('manage', $group);
        $group->delete();

        return $this->noContentResponse('group object deleted successfully');
    }

    public function addUser(Request $request, Group $group, User $user): \Illuminate\Http\JsonResponse
    {
        $this->authorize('manage', $group);
        $group->members()->attach($user);

        return $this->createdResponse($group->members, 'user added successfully to the group');
    }

    public function removeUser(Request $request, Group $group, User $user): \Illuminate\Http\JsonResponse
    {
        $this->authorize('manage', $group);
        $group->members()->delete($user);

        return $this->noContentResponse('group user removed successfully');
    }

    public function reportFileChangeCount(Request $request, Group $group): \Illuminate\Http\JsonResponse
    {
        $this->authorize('manage', $group);
        return $this->okResponse($group->getFileChangeReport(), 'report for number of changes applied on each file in the group prepared successfully');
    }

    public function reportUserFileChangeCount(Request $request, Group $group): \Illuminate\Http\JsonResponse
    {
        return $this->okResponse($group->getUserChangeReport(), 'report for number of changes applied by each user in the group on each file prepared successfully');
    }

    public function reportUserChange(Request $request, Group $group, File $file): JsonResponse
    {
        $this->authorize('manage', $group);
        return $this->okResponse($file->getFileUserChangeReport(), 'report prepared successfully');
    }
}
