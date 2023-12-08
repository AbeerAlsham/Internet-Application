<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function __construct()
    {

    }

    public function index(Request $request): JsonResponse
    {
        $users = User::query()->paginate(10);

        return $this->okResponse($users, 'Users retrieved successfully');
    }

    public function show(Request $request, User $user): JsonResponse
    {
        return $this->okResponse($user, 'User retrieved successfully');
    }

    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $request['password'] = Hash::make($request['password']);

        $user = User::create($request);

        return $this->createdResponse($user, 'user created successfully');
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        $user->delete();

        return $this->noContentResponse('user deleted successfully');
    }
}
