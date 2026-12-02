<?php

namespace App\Filament\DeskWidgets;

use App\Models\SandhiLesson;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Sanskrit', (string) SandhiLesson::query()->count())
                ->description('Devavani')
                ->color('primary'),
            Stat::make('Families', (string) CircleMember::query()->count())
                ->description('Hinduism')
                ->color('success'),
        ];
    }
}
