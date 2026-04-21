<?php

namespace App\Services\Admin;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use App\Services\Common\TokenService as CommonTokenService;
use Illuminate\Support\Facades\DB;

class AdminAuthService
{
    protected $tokenService;

    public function __construct(CommonTokenService $tokenService)
    {
        $this->tokenService = $tokenService;
    }

    public function register(array $data)
    {
        return DB::transaction(function () use ($data) {

                $admin = Admin::create([
                    'name' => $data['name'],
                    'email' => strtolower($data['email']),
                    'password' => Hash::make($data['password'])
                ]);

                // Optional event (can also be queued after commit)
              //  event(new \App\Events\AdminRegistered($admin));

                // Token generation inside transaction
                return $this->tokenService->generateToken($admin);
            });
    }

    public function login(array $data)
    {
        $admin = Admin::where('email', strtolower($data['email']))->first();

        if (!$admin || !Hash::check($data['password'], $admin->password)) {
            throw new \Exception('Invalid credentials');
        }

        // optional event
        // event(new \App\Events\AdminLoggedIn($admin));

        return $this->tokenService->generateToken($admin);
    }
}