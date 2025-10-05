<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;
use Filament\Tables\Table;

class OrdersTable extends BaseWidget
{
    protected static ?string $heading = '🛒 آخر الطلبات';

    public function table(Table $table): Table
    {
        return $table
            ->query(Order::query()->latest()->limit(5))
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('رقم الطلب')->sortable(),
                Tables\Columns\TextColumn::make('user.name')->label('العميل')->searchable(),
                Tables\Columns\TextColumn::make('status')->label('الحالة')->badge()
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'completed',
                        'danger'  => 'canceled',
                    ]),
                Tables\Columns\TextColumn::make('total')->label('الإجمالي')->money('usd', true),
                Tables\Columns\TextColumn::make('created_at')->label('التاريخ')->dateTime('d-m-Y H:i'),
            ])
            ->paginated(false);
    }
}
