<?php

namespace App\Http\Controllers\API\v1;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $users = User::query()->paginate(10);

        return $this->okResponse($users, 'Users retrieved successfully');
    }

    public function show(Request $request, User $user): JsonResponse
    {
        $authUserId =auth('sanctum')->user()->id;

        $userWithSharedGroups = User::withSharedGroups($authUserId)->find($user->id);

        return $this->okResponse($userWithSharedGroups, 'User with shared groups retrieved successfully');
    }
}
