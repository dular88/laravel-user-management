<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\Auth\User\ChangePasswordRequest as UserChangePasswordRequest;
use App\Http\Requests\User\ChangePasswordRequest;
use App\Http\Requests\User\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Services\User\UserService;
use Illuminate\Http\Request;

class UserController extends BaseController
{
     protected $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    public function me(Request $request)
    {
        $user = $request->user()->fresh();
        return $this->success(
            new UserResource($user),
            'User profile fetched successfully'
        );
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = $this->service->updateProfile(auth()->user(), $request);

        return $this->success($user, 'Profile updated');
    }

    public function changePassword(UserChangePasswordRequest $request)
    {
        $this->service->changePassword(auth()->user(), $request->validated());

        return $this->success(null, 'Password changed');
    }

    public function logout()
    {
        $user = request()->user();
        $user->currentAccessToken()->delete();

        return $this->success(null, 'Logged out');
    }

    public function logoutAll()
    {
        $user = request()->user();

        $user->tokens()->delete();

        return $this->success(null, 'Logged out from all devices');
    }
}
