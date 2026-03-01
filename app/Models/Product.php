<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'user_id',
        'client_id',
        'name',
        'description',
        'cost_price',
        'price',
        'quantity',
        'category',
        'active'
    ];

    protected $casts = [
        'active' => 'boolean',
        'cost_price' => 'decimal:2',
        'price' => 'decimal:2',
    ];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function movements()
    {
        return $this->hasMany(Movement::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
