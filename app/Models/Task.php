<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = 
    [
        'date',
        'title',
        'description',
        'is_completed',

    ];
}
