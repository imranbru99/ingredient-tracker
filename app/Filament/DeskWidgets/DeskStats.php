<?php

namespace App\Filament\DeskWidgets;

use App\Models\IngredientTrackerRecord;
use App\Models\IngredientTrackerParty;
use App\Models\IngredientTrackerCash;
use App\Models\IngredientTrackerCrew;
use App\Models\IngredientTrackerSupply;
use App\Models\IngredientTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Ingredient Tracker', (string) IngredientTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Ingredient Tracker', (string) IngredientTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live party rows')->color('primary'),            Stat::make('Money · Pebbleworks', (string) IngredientTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Auckland', (string) IngredientTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Ingredient Tracker', (string) IngredientTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pebbleworks', (string) IngredientTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live diary rows')->color('primary'),
        ];
    }
}
