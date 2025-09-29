<?php

namespace App\Models;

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
        'role',
        'balance',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relasi
    public function purchaseHistories()
    {
        return $this->hasMany(PurchaseHistory::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
