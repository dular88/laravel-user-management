<?php

namespace App\Exceptions;

use Throwable;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register()
    {
        $this->reportable(function (Throwable $e) {
            // You can log here if needed
        });
    }

    public function render($request, Throwable $e)
{
    // Validation Error
    if ($e instanceof ValidationException) {
        return response()->json([
            'status' => false,
            'message' => 'Validation failed',
            'errors' => $e->errors()
        ], 422);
    }

    // Unauthorized (auth issues)
    if ($e instanceof AuthenticationException) {
        return response()->json([
            'status' => false,
            'message' => 'Unauthorized'
        ], 401);
    }

    // Forbidden (authorization)
    if ($e instanceof \Illuminate\Auth\Access\AuthorizationException) {
        return response()->json([
            'status' => false,
            'message' => 'This action is unauthorized.'
        ], 403);
    }

    // Model Not Found
    if ($e instanceof ModelNotFoundException) {
        return response()->json([
            'status' => false,
            'message' => 'Resource not found'
        ], 404);
    }

    // HTTP Exceptions (403, 404 etc.)
    if ($e instanceof HttpException) {
        return response()->json([
            'status' => false,
            'message' => config('app.debug')
                ? ($e->getMessage() ?: $e->getStatusCode())
                : 'Request failed',
            'code' => $e->getStatusCode(),
            'trace' => config('app.debug') ? $e->getTrace() : []
        ], $e->getStatusCode());
    }

    // 🔥 CUSTOM BUSINESS EXCEPTIONS (important for your case)
    if ($e instanceof \Exception) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 400);
    }

    // 🔥 FINAL FALLBACK (Debug Mode)
    return response()->json([
        'status' => false,
        'message' => config('app.debug')
            ? $e->getMessage()
            : 'Something went wrong',
        'trace' => config('app.debug') ? $e->getTrace() : []
    ], 500);
    }
}