<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenanceTransportParty extends Model
{
    protected $table = 'b0493_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'priority_band', 'approved_flag', 'external_ref'];

    protected $casts = ['credit_ok' => 'boolean', 'approved_flag' => 'boolean'];
}
