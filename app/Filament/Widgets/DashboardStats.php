<?php

namespace App\Filament\Widgets;

use App\Models\Division;
use App\Models\Member;
use App\Models\SiteSetting;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Divisi', Division::count())
                ->description('Jumlah divisi yang terdaftar')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('primary'),

            Stat::make('Total Anggota', Member::count())
                ->description('Jumlah anggota terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),

            Stat::make('Pengaturan Website', SiteSetting::count())
                ->description('Konfigurasi website tersimpan')
                ->descriptionIcon('heroicon-m-cog-6-tooth')
                ->color('info'),
        ];
    }
}
