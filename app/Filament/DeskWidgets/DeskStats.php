<?php

namespace App\Filament\DeskWidgets;

use App\Models\TrainingTrackerManufacturingRecord;
use App\Models\TrainingTrackerManufacturingParty;
use App\Models\TrainingTrackerManufacturingCash;
use App\Models\TrainingTrackerManufacturingCrew;
use App\Models\TrainingTrackerManufacturingSupply;
use App\Models\TrainingTrackerManufacturingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Training Tracker Manufacturing', (string) TrainingTrackerManufacturingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Training Tracker Manufacturing', (string) TrainingTrackerManufacturingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live party rows')->color('primary'),            Stat::make('Money · Elmhouse', (string) TrainingTrackerManufacturingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Hanoi', (string) TrainingTrackerManufacturingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Training Tracker Manufacturing', (string) TrainingTrackerManufacturingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Elmhouse', (string) TrainingTrackerManufacturingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live diary rows')->color('primary'),
        ];
    }
}
