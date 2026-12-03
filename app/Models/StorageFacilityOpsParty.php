<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StorageFacilityOpsParty extends Model
{
    protected $table = 'b0875_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'open_balance', 'credit_ok', 'condition_note'];

    protected $casts = ['open_balance' => 'decimal:2', 'credit_ok' => 'boolean'];
}
