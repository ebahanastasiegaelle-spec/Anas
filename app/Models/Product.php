<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock_quantity',
        'alert_threshold',
        'user_id', // 🔥 AJOUT OBLIGATOIRE
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}