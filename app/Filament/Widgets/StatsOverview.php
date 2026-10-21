<?php

namespace App\Filament\Widgets;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalDepartments = Department::count();
        $totalPositions = Position::count();
        $totalEmployees = Employee::where("status", "active")->count();

        return [
            Stat::make('Total Departments', $totalDepartments)
                ->icon(Heroicon::BuildingOffice2)
                ->description('Total department yang tersedia'),
            Stat::make('Total Positions', $totalPositions)
                ->icon(Heroicon::Briefcase)
                ->description('Total Jabatan yang tersedia'),
            Stat::make('Total Employees', $totalEmployees)
                ->icon(Heroicon::Users)
                ->description('Total karyawan yang tersedia'),
        ];
    }
}