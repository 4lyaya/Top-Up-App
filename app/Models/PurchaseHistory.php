<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'topup_id',
        'game_user_id',
        'game_server_id',
        'status',
        'amount',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function topup()
    {
        return $this->belongsTo(Topup::class);
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }
}
