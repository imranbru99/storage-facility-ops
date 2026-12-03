<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StorageFacilityOpsCrew extends Model
{
    protected $table = 'b0875_crew';

    protected $fillable = ['phone_no', 'hired_on', 'station_name', 'review_on', 'badge_code', 'crew_note'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date'];
}
