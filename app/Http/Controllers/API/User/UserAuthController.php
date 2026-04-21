<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\Auth\User\LoginRequest;
use App\Http\Requests\Auth\User\RegisterRequest;
use App\Http\Requests\Auth\User\ResendVerificationEmailRequest;
use App\Http\Requests\Auth\User\VerifyEmailRequest;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Services\User\UserAuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserAuthController extends BaseController
{
    protected $authService;

    public function __construct(UserAuthService $authService){
        $this->authService = $authService;
    }

   /**
     * Register new user
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $data = $this->authService->register($request->validated());

        return $this->success($data, 'User registered successfully');
    }

        /**
     * Login user
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $data = $this->authService->login($request->validated());

        return $this->success($data, 'Login successful');
    }

    public function verifyEmail(VerifyEmailRequest $request): JsonResponse
    {
        $this->authService->verifyEmail($request->token);

        return $this->success(null, 'Email verified successfully');
    }

    public function resendVerification(ResendVerificationEmailRequest $request): JsonResponse
    {
        $this->authService->resendVerification($request->email);

        return $this->success(null, 'Verification email sent');
    }

    public function forgotPassword(ForgotPasswordRequest $request)
    {
    $this->authService->forgotPassword($request->email);

    return $this->success(null, 'Reset link sent');
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
    $this->authService->resetPassword(
        $request->token,
        $request->password
    );

    return $this->success(null, 'Password reset successful');
    }

    protected function success($data = null, string $message = 'Success', int $code = 200): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data
        ], $code);
    }

    /**
     * Standard error response
     */
    protected function error(string $message = 'Error', int $code = 400): JsonResponse
    {
        return response()->json([
            'status' => false,
            'message' => $message
        ], $code);
    }
}
