<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManglikStatus extends Model
{
     protected $table = 'manglik_statuses';

    protected $fillable = [
        'name_en',
        'name_hi',
        'status'
    ];
}
