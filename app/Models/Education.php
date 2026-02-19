<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations';   // 👈 Force correct table

    protected $fillable = [
        'name_en',
        'name_hi',
        'status'
    ];
}
