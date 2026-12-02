<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Siswa;
use App\Models\NilaiRapor;
use App\Models\User;

class StatistikDashboard extends BaseWidget
{
    // Atur lebar widget agar memenuhi layar (full width)
    protected int | string | array $columnSpan = 'full';

    // Atur urutan widget agar muncul paling atas
    protected static ?int $sort = 1;

    // (Opsional) Hanya Admin yang bisa lihat statistik ini
    // public static function canView(): bool
    // {
    //     return auth()->user()->hasRole('admin');
    // }

    protected function getStats(): array
    {
        return [
            Stat::make('Total Siswa', Siswa::count())
                ->description('Jumlah seluruh siswa aktif')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
                
            Stat::make('Total Guru', User::role('guru')->count())
                ->description('Jumlah guru terdaftar')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),

            Stat::make('Total Rapor', NilaiRapor::count())
                ->description('Rapor yang sudah diinput')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('warning'),
        ];
    }
}