<?php

namespace App\Filament\Widgets;

use App\Models\Beneficiary;
use App\Models\CriticalCase;
use App\Models\ScheduledVisit;
use App\Models\Visit;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalBeneficiaries = Beneficiary::where('status', 'active')->count();
        $visitsThisMonth = Visit::whereMonth('visit_date', now()->month)
            ->whereYear('visit_date', now()->year)
            ->count();
        $upcomingVisits = ScheduledVisit::where('status', 'pending')
            ->where('scheduled_date', '>=', now())
            ->count();
        $openCases = CriticalCase::whereIn('status', ['open', 'in_progress'])->count();

        $upcomingBirthdays = Beneficiary::where('status', 'active')
            ->whereNotNull('date_of_birth')
            ->get()
            ->filter(fn ($b) => $b->hasUpcomingBirthday(30))
            ->count();

        return [
            Stat::make('Active Beneficiaries', $totalBeneficiaries)
                ->description('Total active beneficiaries')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success')
                ->chart([7, 3, 4, 5, 6, 3, 5]),
            Stat::make('Visits This Month', $visitsThisMonth)
                ->description('Visits completed this month')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('info')
                ->chart([3, 5, 7, 4, 6, 8, 5]),
            Stat::make('Upcoming Visits', $upcomingVisits)
                ->description('Scheduled pending visits')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('warning'),
            Stat::make('Open Cases', $openCases)
                ->description('Critical cases needing attention')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($openCases > 0 ? 'danger' : 'success'),
            Stat::make('Upcoming Birthdays', $upcomingBirthdays)
                ->description('Birthdays in next 30 days')
                ->descriptionIcon('heroicon-m-cake')
                ->color('primary'),
        ];
    }
}
