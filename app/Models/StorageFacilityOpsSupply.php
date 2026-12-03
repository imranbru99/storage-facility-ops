<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StorageFacilityOpsSupply extends Model
{
    protected $table = 'b0875_supply';

    protected $fillable = ['contact_name', 'contract_until', 'tax_number', 'currency_code', 'last_cost', 'next_delivery'];

    protected $casts = ['contract_until' => 'date', 'last_cost' => 'decimal:2', 'next_delivery' => 'date'];
}
