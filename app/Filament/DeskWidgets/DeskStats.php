<?php

namespace App\Filament\DeskWidgets;

use App\Models\AllInOneBusinessRecord;
use App\Models\AllInOneBusinessParty;
use App\Models\AllInOneBusinessCash;
use App\Models\AllInOneBusinessCrew;
use App\Models\AllInOneBusinessSupply;
use App\Models\AllInOneBusinessDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('All in One Business', (string) AllInOneBusinessRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · All in One Business', (string) AllInOneBusinessParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live party rows')->color('primary'),            Stat::make('Money · Silverpoint', (string) AllInOneBusinessCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mumbai', (string) AllInOneBusinessCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · All in One Business', (string) AllInOneBusinessSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Silverpoint', (string) AllInOneBusinessDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live diary rows')->color('primary'),
        ];
    }
}
