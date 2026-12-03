<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenanceTransportCrew extends Model
{
    protected $table = 'b0493_crew';

    protected $fillable = ['crew_name', 'role_title', 'hired_on', 'station_name', 'overtime_ok', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
