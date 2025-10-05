<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Order;

class OrdersStatusChart extends ChartWidget
{
    protected static ?string $heading = '🥧 توزيع حالات الطلبات';

    protected function getData(): array
    {
        $pending   = Order::where('status', 'pending')->count();
        $completed = Order::where('status', 'completed')->count();
        $canceled  = Order::where('status', 'canceled')->count();

        return [
            'datasets' => [
                [
                    'label' => 'حالات الطلب',
                    'data' => [$pending, $completed, $canceled],
                    'backgroundColor' => [
                        '#facc15', // أصفر
                        '#22c55e', // أخضر
                        '#ef4444', // أحمر
                    ],
                ],
            ],
            'labels' => ['قيد المعالجة', 'مكتمل', 'ملغي'],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }

    public function getColumnSpan(): int | array
    {
        return 1; // عمود واحد
    }
}
