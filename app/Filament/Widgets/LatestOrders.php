<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Tables;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestOrders extends BaseWidget
{
    protected static ?string $heading = '🧾 آخر الطلبات';

    protected function getTableQuery(): Builder
    {
        return Order::query()->latest()->limit(5);
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('id')
                ->label('#')
                ->sortable()
                ->extraAttributes(['class' => 'font-semibold text-gray-700 dark:text-gray-200']),

            Tables\Columns\TextColumn::make('customer_name')
                ->label('العميل')
                ->searchable()
                ->extraAttributes(['class' => 'text-gray-600 dark:text-gray-300']),

            Tables\Columns\BadgeColumn::make('status')
                ->label('الحالة')
                ->colors([
                    'success' => 'مكتمل',
                    'warning' => 'قيد المعالجة',
                    'danger'  => 'ملغي',
                ])
                ->formatStateUsing(fn ($state) => match ($state) {
                    'completed' => '✅ مكتمل',
                    'processing' => '🟡 قيد المعالجة',
                    'canceled' => '❌ ملغي',
                    default => '—',
                }),

            Tables\Columns\TextColumn::make('total')
                ->label('الإجمالي ($)')
                ->money('usd')
                ->extraAttributes(['class' => 'text-primary font-semibold']),

            Tables\Columns\TextColumn::make('created_at')
                ->label('التاريخ')
                ->date('Y-m-d')
                ->sortable(),
        ];
    }
}
