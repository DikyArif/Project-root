<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskEvent extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['event_name', 'payload'];

    protected $casts = [
        'payload' => 'array',
    ];
}
