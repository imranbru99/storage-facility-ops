<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StorageFacilityOpsDiary extends Model
{
    protected $table = 'b0875_diary';

    protected $fillable = ['location_name', 'severity', 'witness_name', 'minutes_spent', 'next_step', 'diary_note'];

    protected $casts = [];
}
