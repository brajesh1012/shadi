<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncomeRange extends Model
{
    protected $table = 'income_ranges';

    protected $fillable = [
        'name_en',
        'name_hi',
        'status'
    ];
}
