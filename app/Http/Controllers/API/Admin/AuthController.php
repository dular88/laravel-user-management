<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Admin\RegisterRequest as AdminRegisterRequest;
use App\Services\Admin\AdminAuthService;
use Illuminate\Http\Request;


use App\Services\Common\TokenService as CommonTokenService;

class AuthController extends Controller
{
    protected $authService, $tokenService;
    public function __construct(AdminAuthService $authService, CommonTokenService $tokenService
    ) {
        $this->authService = $authService;
        $this->tokenService = $tokenService;
    }

    public function register(AdminRegisterRequest $req)
    {
        return response()->json(
            $this->authService->register($req->validated())
        );
    }

    public function login(Request $req)
    {
        return response()->json(
            $this->authService->login($req->only('email','password'))
        );
    }

    public function refresh(Request $req)
    {
        return response()->json(
            $this->tokenService->refresh($req->refresh_token)
        );
    }

    public function me(Request $request)
    {
        return response()->json([
            'status' => true,
            'data' => $request->user()
        ]);
    }

    public function logout(Request $req)
    {
        $this->tokenService->revokeAll($req->user());

        return response()->json(['message'=>'Logged out']);
    }
}
