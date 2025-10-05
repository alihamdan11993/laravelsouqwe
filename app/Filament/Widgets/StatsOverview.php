<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('📦 إجمالي الطلبات', '1')
                ->description('منذ البداية')
                ->color('primary')
                ->icon('heroicon-o-cube')
                ->extraAttributes([
                    'class' => 'bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-lg rounded-2xl hover:scale-[1.02] transition-transform duration-300',
                ]),

            Stat::make('💰 المبيعات', '$0.00')
                ->description('الإجمالي بالدولار')
                ->color('success')
                ->icon('heroicon-o-currency-dollar')
                ->extraAttributes([
                    'class' => 'bg-gradient-to-r from-emerald-500 to-green-600 text-white shadow-lg rounded-2xl hover:scale-[1.02] transition-transform duration-300',
                ]),

            Stat::make('👥 العملاء', '1')
                ->description('المستخدمين المسجلين')
                ->color('secondary')
                ->icon('heroicon-o-users')
                ->extraAttributes([
                    'class' => 'bg-gradient-to-r from-purple-500 to-indigo-600 text-white shadow-lg rounded-2xl hover:scale-[1.02] transition-transform duration-300',
                ]),
        ];
    }
}
