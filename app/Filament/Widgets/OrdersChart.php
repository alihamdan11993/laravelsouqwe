<?php

namespace App\Filament\Widgets;

use Filament\Widgets\BarChartWidget;

class OrdersChart extends BarChartWidget
{
    protected static ?string $heading = '📊 عدد الطلبات اليومية';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'عدد الطلبات',
                    'data' => [1, 2, 1, 3, 2, 4],
                    'backgroundColor' => '#3B82F6',
                ],
            ],
            'labels' => ['10-01', '10-02', '10-03', '10-04', '10-05', '10-06'],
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
