<?php

namespace App\Filament\Widgets;

use Filament\Widgets\LineChartWidget;

class SalesChart extends LineChartWidget
{
    protected static ?string $heading = '📈 المبيعات آخر 30 يوم';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'المبيعات',
                    'data' => [10, 50, 25, 70, 45, 90],
                    'borderColor' => '#3B82F6',
                    'backgroundColor' => 'rgba(59,130,246,0.2)',
                    'tension' => 0.4,
                    'fill' => true,
                ],
            ],
            'labels' => ['01', '05', '10', '15', '20', '25', '30'],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['display' => true],
            ],
            'scales' => [
                'y' => ['grid' => ['color' => '#E5E7EB']],
                'x' => ['grid' => ['display' => false]],
            ],
        ];
    }
}
