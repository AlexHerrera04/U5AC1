<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorit extends Model
{
    protected $table = 'favorits';

    protected $fillable = [
        'post_id',
        'title',
        'body',
        'user_id',
    ];
}