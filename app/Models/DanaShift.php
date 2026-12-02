<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DanaShift extends Model
{
    protected $table = 'dana_shifts';

    protected $fillable = ['volunteer', 'shift_on', 'duty', 'center_name', 'confirmed', 'hours', 'note'];

    protected $casts = ['shift_on' => 'date', 'confirmed' => 'boolean'];
}
