<?php

namespace App\Filament\DeskWidgets;

use App\Models\EquipmentMaintenanceTransportRecord;
use App\Models\EquipmentMaintenanceTransportParty;
use App\Models\EquipmentMaintenanceTransportCash;
use App\Models\EquipmentMaintenanceTransportCrew;
use App\Models\EquipmentMaintenanceTransportSupply;
use App\Models\EquipmentMaintenanceTransportDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Equipment Maintenance Transport', (string) EquipmentMaintenanceTransportRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Equipment Maintenance Transport', (string) EquipmentMaintenanceTransportParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Quarryline', (string) EquipmentMaintenanceTransportCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Johannesburg', (string) EquipmentMaintenanceTransportCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Equipment Maintenance Transport', (string) EquipmentMaintenanceTransportSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quarryline', (string) EquipmentMaintenanceTransportDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
