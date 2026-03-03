<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
// Menggunakan User Authenticatable khusus MongoDB
use MongoDB\Laravel\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;
// Interface wajib untuk JWT
use Tymon\JWTAuth\Contracts\JWTSubject;
use MongoDB\Laravel\Eloquent\Model;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    // Menentukan koneksi dan koleksi MongoDB
    protected $connection = 'mongodb';
    protected $collection = 'users';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // --- Method Wajib JWTSubject ---

    /**
     * Mendapatkan identifier yang akan disimpan di dalam klaim sub JWT.
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Menambahkan klaim kustom ke JWT.
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
}