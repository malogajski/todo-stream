<?php

namespace App\Models;

use App\Enums\TodoStatus;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    protected $fillable = [
        'uuid',
        'title',
        'status',
        'ip',
    ];

    protected $casts = [
        'status' => TodoStatus::class,
    ];
}
