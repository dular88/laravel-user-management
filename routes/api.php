<?php

use App\Http\Controllers\API\Admin\AdminUserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\Admin\AuthController;
use App\Http\Controllers\API\User\UserAuthController;
use App\Http\Controllers\API\User\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});



Route::prefix('admin')->name('admin.')->group(function () {

    // Public Routes
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register')
        ->middleware('throttle:5,1'); // prevent abuse

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login')
        ->middleware('throttle:5,1');

    Route::post('/refresh', [AuthController::class, 'refresh'])
        ->name('refresh');

    // Protected Routes
    Route::middleware(['auth:sanctum'])->group(function () {

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        Route::get('/me', [AuthController::class, 'me'])
            ->name('me');

    });
});


/*
|--------------------------------------------------------------------------
| ADMIN USER MANAGEMENT ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth:sanctum'])->group(function () {

    // 🔐 (Optional: add role middleware later)
    // ->middleware(['auth:sanctum', 'role:admin'])

    Route::prefix('users')->group(function () {

        Route::get('/', [AdminUserController::class, 'index']);        // list + search + pagination
        Route::post('/', [AdminUserController::class, 'store']);       // create user
        Route::get('/{id}', [AdminUserController::class, 'show']);     // view user
        Route::put('/{id}', [AdminUserController::class, 'update']);   // update user
        Route::delete('/{id}', [AdminUserController::class, 'destroy']); // soft delete

        Route::patch('/{id}/status', [AdminUserController::class, 'toggleStatus']); // activate/deactivate

        // 🔥 Advanced (recommended)
        Route::patch('/{id}/restore', [AdminUserController::class, 'restore']);
        Route::delete('/{id}/force', [AdminUserController::class, 'forceDelete']);
    });
});



Route::prefix('user')->name('user.')->group(function () {

    // Public
Route::post('/register', [UserAuthController::class, 'register'])
        ->middleware('throttle:5,1');

    Route::post('/login', [UserAuthController::class, 'login'])
        ->middleware('throttle:5,1');

    Route::post('/refresh', [UserAuthController::class, 'refresh'])
        ->middleware('throttle:10,1');

    Route::get('/verify-email', [UserAuthController::class, 'verifyEmail'])
        ->middleware('throttle:10,1');

    Route::post('/resend-verification', [UserAuthController::class, 'resendVerification'])
        ->middleware('throttle:3,1');

    Route::post('/forgot-password', [UserAuthController::class, 'forgotPassword'])
        ->middleware('throttle:3,1');

    Route::post('/reset-password', [UserAuthController::class, 'resetPassword'])
        ->middleware('throttle:5,1');
//     Route::get('/reset-password', function (Illuminate\Http\Request $request) {
//     return response()->json([
//         'token' => $request->token,
//         'message' => 'Token received, now call POST API to reset password'
//     ]);
// });


    // Protected
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [UserController::class, 'me']);
        Route::put('/profile', [UserController::class, 'updateProfile']);
        Route::post('/change-password', [UserController::class, 'changePassword']);
        Route::post('/logout', [UserController::class, 'logout']);
        Route::post('/logout-all', [UserController::class, 'logoutAll']);
    }); 
});


Route::fallback(function () {
    return response()->json([
        'status' => false,
        'message' => 'Route not found'
    ], 404);
});