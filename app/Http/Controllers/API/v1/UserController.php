<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function __construct()
    {

    }
    public function index(Request $request)
    {
        $users = User::with(['files', 'groups'])->paginate(10);
        return $this->okResponse($users, 'Users with Group Files retrieved successfully');
    }

    public function show(Request $request, User $user): \Illuminate\Http\JsonResponse
    {

        return $this->okResponse($user, 'User retrieved successfully');
    }

    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);

        return $this->createdResponse($user, 'user created successfully');
    }

    public function destroy(Request $request, User $user)
    {
        $user->delete();
        return $this->noContentResponse('user deleted successfully');
    }

    public function test(Request $request)
    {
        dd(phpinfo());
    }
}
