<?php

namespace App\Filament\DeskWidgets;

use App\Models\MultiCurrencyPropertyRecord;
use App\Models\MultiCurrencyPropertyParty;
use App\Models\MultiCurrencyPropertyCash;
use App\Models\MultiCurrencyPropertyCrew;
use App\Models\MultiCurrencyPropertySupply;
use App\Models\MultiCurrencyPropertyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Multi Currency Property', (string) MultiCurrencyPropertyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Multi Currency Property', (string) MultiCurrencyPropertyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live party rows')->color('primary'),            Stat::make('Money · Timbertable', (string) MultiCurrencyPropertyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Accra', (string) MultiCurrencyPropertyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Multi Currency Property', (string) MultiCurrencyPropertySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Timbertable', (string) MultiCurrencyPropertyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live diary rows')->color('primary'),
        ];
    }
}
