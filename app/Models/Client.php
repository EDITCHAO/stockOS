<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'business_name',
        'email',
        'phone',
        'address',
        'app_version',
        'is_beta_tester',
        'active',
    ];

    protected $casts = [
        'is_beta_tester' => 'boolean',
        'active' => 'boolean',
    ];

    // Relations
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function supplies()
    {
        return $this->hasMany(Supply::class);
    }

    public function movements()
    {
        return $this->hasMany(Movement::class);
    }
}
