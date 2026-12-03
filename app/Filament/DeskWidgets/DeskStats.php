<?php

namespace App\Filament\DeskWidgets;

use App\Models\StorageFacilityOpsRecord;
use App\Models\StorageFacilityOpsParty;
use App\Models\StorageFacilityOpsCash;
use App\Models\StorageFacilityOpsCrew;
use App\Models\StorageFacilityOpsSupply;
use App\Models\StorageFacilityOpsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Storage Facility', (string) StorageFacilityOpsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Storage Facility', (string) StorageFacilityOpsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live party rows')->color('primary'),            Stat::make('Money · Swifthall', (string) StorageFacilityOpsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dhaka', (string) StorageFacilityOpsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Storage Facility', (string) StorageFacilityOpsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Swifthall', (string) StorageFacilityOpsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live diary rows')->color('primary'),
        ];
    }
}
