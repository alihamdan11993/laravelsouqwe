<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductVariantResource\Pages;
use App\Models\ProductVariant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProductVariantResource extends Resource
{
    protected static ?string $model = ProductVariant::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Catalog';
    protected static ?string $pluralModelLabel = 'Product Variants';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('product_id')
                ->required()
                ->numeric(),

            Forms\Components\TextInput::make('sku')
                ->label('SKU')
                ->required(),

            // الأسعار بالدولار (DECIMAL). لو كنت تخزّن بالسِنتات حَوِّلها كما في الجدول تحت.
            Forms\Components\TextInput::make('price')
                ->required()
                ->numeric()
                ->step('0.01')
                ->prefix('$'),

            Forms\Components\TextInput::make('compare_at_price')
                ->numeric()
                ->step('0.01')
                ->prefix('$'),

            Forms\Components\TextInput::make('cost')
                ->numeric()
                ->step('0.01')
                ->prefix('$'),

            Forms\Components\TextInput::make('weight')
                ->numeric()
                ->step('0.01'),

            Forms\Components\Textarea::make('attributes')
                ->required()
                ->columnSpanFull(),

            Forms\Components\Toggle::make('is_active')
                ->label('Active')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('product_id')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable(),

                // لو السعر بالدولار (DECIMAL):
                Tables\Columns\TextColumn::make('price')
                    ->label('Price')
                    ->formatStateUsing(fn ($v) => is_numeric($v) ? (float) $v : 0)
                    ->money('USD', false)
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('compare_at_price')
                    ->label('Compare at')
                    ->formatStateUsing(fn ($v) => is_numeric($v) ? (float) $v : 0)
                    ->money('USD', false)
                    ->sortable(),

                Tables\Columns\TextColumn::make('cost')
                    ->label('Cost')
                    ->formatStateUsing(fn ($v) => is_numeric($v) ? (float) $v : 0)
                    ->money('USD', false)
                    ->sortable(),

                Tables\Columns\TextColumn::make('weight')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductVariants::route('/'),
            'create' => Pages\CreateProductVariant::route('/create'),
            'edit' => Pages\EditProductVariant::route('/{record}/edit'),
        ];
    }
}
