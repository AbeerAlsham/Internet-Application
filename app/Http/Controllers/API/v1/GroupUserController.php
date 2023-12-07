<?php

namespace App\Http\Controllers\API\v1;

use App\Enum\GroupRoleEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\v1\GroupUserDestroyRequest;
use App\Http\Requests\v1\GroupUserStoreRequest;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;

class GroupUserController extends Controller
{
    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(Request $request, Group $group, User $user): \Illuminate\Http\JsonResponse
    {
       

        return $this->createdResponse($group, 'user added successfully to the group');
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function destroy(Request $request, Group $group, User $user): \Illuminate\Http\JsonResponse
    {

        return $this->noContentResponse('group user removed successfully');
    }
}
