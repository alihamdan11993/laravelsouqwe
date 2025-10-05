<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

use App\Filament\Widgets\WelcomeWidget;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\SalesChart;
use App\Filament\Widgets\OrdersChart;
use App\Filament\Widgets\OrdersStatusChart;
use App\Filament\Widgets\OrdersTable;
use App\Filament\Widgets\UsersTable;
use App\Filament\Widgets\TopProducts;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'لوحة التحكم';
    protected static ?string $title = '📊 لوحة التحكم - Souqwe';

    /** ✅ ترتيب الودجتات */
    public function getWidgets(): array
    {
        return [
            // 🔹 القسم الأول – ودجت الترحيب
            WelcomeWidget::class,

            // 🔹 القسم الثاني – الإحصاءات العامة
            StatsOverview::class,

            // 🔹 القسم الثالث – الرسوم البيانية
            SalesChart::class,
            OrdersChart::class,
            OrdersStatusChart::class,

            // 🔹 القسم الرابع – الجداول
            OrdersTable::class,
            UsersTable::class,
            TopProducts::class,
        ];
    }

    /** ✅ توزيع الأعمدة */
    public function getColumns(): int|array
    {
        return [
            'default' => 1,
            'md' => 2,
            'xl' => 3,
        ];
    }
}
