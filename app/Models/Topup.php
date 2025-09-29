<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Topup extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_id',
        'package_name',
        'price',
        'game_options',
    ];

    protected $casts = [
        'game_options' => 'array',
    ];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function purchaseHistories()
    {
        return $this->hasMany(PurchaseHistory::class);
    }
}
