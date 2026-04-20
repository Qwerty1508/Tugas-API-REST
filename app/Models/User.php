<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable; // Kita buang HasApiTokens (milik Sanctum)

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * 2. Tambahkan fungsi ini untuk mendapatkan identifier JWT (biasanya ID user)
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * 3. Tambahkan fungsi ini jika ingin menambahkan info tambahan di dalam token
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
}