<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeletedClient extends Model
{
    protected $fillable = [
        'email',
        'name',
        'reason',
        'deleted_at',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];
}
