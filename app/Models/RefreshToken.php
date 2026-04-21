<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RefreshToken extends Model
{
    protected $fillable = [
        'token',
        'expires_at',
        'revoked',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'revoked' => 'boolean'
    ];

    // 🔥 Polymorphic relation
    public function tokenable()
    {
        return $this->morphTo();
    }

    public function isValid()
    {
        return !$this->revoked && $this->expires_at->isFuture();
    }
}
