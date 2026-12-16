<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi Mitra
    public function mitra()
    {
        return $this->hasOne(Mitra::class);
    }

    // Relasi Keranjang
    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    // Relasi Pesanan
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
