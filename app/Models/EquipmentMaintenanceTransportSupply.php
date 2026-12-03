<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenanceTransportSupply extends Model
{
    protected $table = 'b0493_supply';

    protected $fillable = ['supplier_name', 'item_name', 'preferred', 'contact_name', 'min_order', 'currency_code'];

    protected $casts = ['preferred' => 'boolean'];
}
