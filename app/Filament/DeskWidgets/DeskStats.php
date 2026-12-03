<?php

namespace App\Filament\DeskWidgets;

use App\Models\HotelWhiteLabelRecord;
use App\Models\HotelWhiteLabelParty;
use App\Models\HotelWhiteLabelCash;
use App\Models\HotelWhiteLabelCrew;
use App\Models\HotelWhiteLabelSupply;
use App\Models\HotelWhiteLabelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Hotel White Label', (string) HotelWhiteLabelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Hotel White Label', (string) HotelWhiteLabelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live party rows')->color('primary'),            Stat::make('Money · Lanternmill', (string) HotelWhiteLabelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Busan', (string) HotelWhiteLabelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Hotel White Label', (string) HotelWhiteLabelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lanternmill', (string) HotelWhiteLabelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live diary rows')->color('primary'),
        ];
    }
}
