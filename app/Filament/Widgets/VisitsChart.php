<?php

namespace App\Filament\Widgets;

use App\Models\Visit;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class VisitsChart extends ChartWidget
{
    protected static ?string $heading = 'Visits Over Last 6 Months';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $months = collect();
        $data = collect();

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months->push($date->format('M Y'));
            $data->push(
                Visit::whereMonth('visit_date', $date->month)
                    ->whereYear('visit_date', $date->year)
                    ->count()
            );
        }

        return [
            'datasets' => [
                [
                    'label' => 'Visits',
                    'data' => $data->toArray(),
                    'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                    'borderColor' => 'rgb(59, 130, 246)',
                ],
            ],
            'labels' => $months->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
