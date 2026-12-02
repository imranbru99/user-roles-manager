<?php

namespace App\Filament\DeskWidgets;

use App\Models\RoleGrant;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Roles', (string) RoleGrant::query()->count())
                ->description('Rolesdesk records')
                ->color('primary'),
        ];
    }
}
