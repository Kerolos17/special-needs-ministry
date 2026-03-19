<?php

namespace App\Filament\Widgets;

use App\Models\Beneficiary;
use Filament\Widgets\ChartWidget;

class BeneficiariesByDisabilityChart extends ChartWidget
{
    protected static ?string $heading = 'Beneficiaries by Disability Type';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $data = Beneficiary::where('status', 'active')
            ->whereNotNull('disability_type')
            ->selectRaw('disability_type, count(*) as count')
            ->groupBy('disability_type')
            ->pluck('count', 'disability_type');

        $colors = [
            'rgba(255, 99, 132, 0.7)',
            'rgba(54, 162, 235, 0.7)',
            'rgba(255, 206, 86, 0.7)',
            'rgba(75, 192, 192, 0.7)',
            'rgba(153, 102, 255, 0.7)',
            'rgba(255, 159, 64, 0.7)',
            'rgba(199, 199, 199, 0.7)',
            'rgba(83, 102, 255, 0.7)',
        ];

        return [
            'datasets' => [
                [
                    'label' => 'Beneficiaries',
                    'data' => $data->values()->toArray(),
                    'backgroundColor' => array_slice($colors, 0, $data->count()),
                ],
            ],
            'labels' => $data->keys()->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
