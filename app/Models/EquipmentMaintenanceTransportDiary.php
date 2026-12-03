<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenanceTransportDiary extends Model
{
    protected $table = 'b0493_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'location_name', 'closed_flag', 'entry_body'];

    protected $casts = ['happened_at' => 'datetime', 'closed_flag' => 'boolean'];
}
