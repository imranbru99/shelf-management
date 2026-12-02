<?php

namespace App\Filament\DeskWidgets;

use App\Models\ShelfManagementRecord;
use App\Models\ShelfManagementParty;
use App\Models\ShelfManagementCash;
use App\Models\ShelfManagementCrew;
use App\Models\ShelfManagementSupply;
use App\Models\ShelfManagementDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Shelf Management', (string) ShelfManagementRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Shelf Management', (string) ShelfManagementParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Kindredlane', (string) ShelfManagementCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Riyadh', (string) ShelfManagementCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Shelf Management', (string) ShelfManagementSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Kindredlane', (string) ShelfManagementDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
