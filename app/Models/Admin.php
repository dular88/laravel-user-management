<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // ✅ FIX
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable
{
    use HasFactory;
    use HasApiTokens;

    protected $fillable = ['name', 'email', 'password'];
    protected $hidden = ['password'];

    public function refreshTokens(){
        return $this->morphMany(RefreshToken::class, 'tokenable');
    }
    

    public function tokenName()
    {
        return 'admin';
    }
}
