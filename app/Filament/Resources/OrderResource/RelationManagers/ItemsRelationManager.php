<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('product_variant_id')
                ->relationship('productVariant', 'name') // لازم موديل ProductVariant يكون موجود
                ->required(),
            Forms\Components\TextInput::make('qty')->numeric()->required(),
            Forms\Components\TextInput::make('price')->numeric()->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('productVariant.name')->label('Product'),
                Tables\Columns\TextColumn::make('qty'),
                Tables\Columns\TextColumn::make('price')->money('usd', true),
            ]);
    }
}
