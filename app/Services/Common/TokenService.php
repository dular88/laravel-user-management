<?php
namespace App\Services\Common;

use App\Models\Admin;
use App\Models\RefreshToken;
use Illuminate\Support\Str;

class TokenService{
    public function generateToken($model){
        $accessToken = $model->createToken($model->tokenName())->plainTextToken;

        $plainToken = Str::random(64);

        $model->refreshTokens()->create([
            'token'=> hash('sha256', $plainToken),
            'expires_at'=> now()->addDays(2),
            'revoked'=> false,
            'ip_address'=> request()->ip(),
            'user_agent'=> request()->userAgent()
        ]);

        return [
            'access_token'=> $accessToken,
            'refresh_token'=> $plainToken,
            'token_type'=> 'Bearer'
        ];
    }

    public function refresh(string $token){
        $hashed = hash('sha256', $token);
        $refreshToken = RefreshToken::where('token', $hashed)->first();

        if(!$refreshToken || !$refreshToken->isValid()){
            throw new \Exception('Invalid or expired refresh token');
        }
    }

    public function revokeAll($admin){
        $admin->tokens()->delete();
        $admin->refreshTokens()->update(['revoked'=> true]);
    }


}