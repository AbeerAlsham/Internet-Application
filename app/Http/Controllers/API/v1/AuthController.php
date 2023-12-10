<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\v1\LoginRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
       $user = $request->user;

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->okResponse(['user' => $user, 'token' => $token], 'User logged in successfully');
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return $this->acceptedResponse('User logged out successfully');
    }

    public function register(Request $request): JsonResponse
    {

        $request['password'] = Hash::make($request['password']);

        $user = User::create($request->all());

        return $this->createdResponse($user, 'user registered successfully');
    }

    public function destroy(Request $request): JsonResponse
    {
        $user = $request->user();

        $user->delete();

        return $this->noContentResponse('user account destroyed successfully');
    }
}
