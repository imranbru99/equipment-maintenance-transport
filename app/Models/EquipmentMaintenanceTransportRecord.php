<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenanceTransportRecord extends Model
{
    protected $table = 'b0493_record';

    protected $fillable = ['asset_code', 'fault_title', 'downtime_hr', 'odometer_km', 'tax_amount', 'balance_due'];

    protected $casts = ['tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
