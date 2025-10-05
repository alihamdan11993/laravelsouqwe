<?php

namespace App\Filament\Widgets;

use App\Models\OrderItem;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

class TopProducts extends BaseWidget
{
    protected static ?string $heading = '🏆 المنتجات الأكثر مبيعًا';

    public function table(Table $table): Table
    {
        $query = OrderItem::selectRaw('product_variant_id as id, SUM(qty) as total_sold, SUM(qty * price) as total_revenue')
            ->groupBy('product_variant_id')
            ->orderByDesc('total_sold')
            ->with('variant')
            ->limit(5);

        return $table
            ->query($query)
            ->columns([
                Tables\Columns\TextColumn::make('variant.name')
                    ->label('المنتج')
                    ->default('غير متوفر')
                    ->searchable(),

                Tables\Columns\TextColumn::make('total_sold')
                    ->label('إجمالي الكمية')
                    ->sortable(),

                Tables\Columns\TextColumn::make('total_revenue')
                    ->label('إجمالي الإيرادات')
                    ->money('usd', true)
                    ->sortable(),
            ]);
    }
}
