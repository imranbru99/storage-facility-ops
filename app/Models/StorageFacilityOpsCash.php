<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StorageFacilityOpsCash extends Model
{
    protected $table = 'b0875_cash';

    protected $fillable = ['reference_code', 'chase_on', 'net_amount', 'tax_amount', 'paid_amount', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
