<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BrandResource\Pages;
use App\Models\Brand;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BrandResource extends Resource
{
    protected static ?string $model = Brand::class;

    protected static ?string $navigationIcon = 'heroicon-o-bookmark';
    protected static ?string $navigationGroup = 'Catalog';
    protected static ?string $navigationLabel = 'Brands';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name.ar')
                    ->label('اسم العلامة (عربي)')
                    ->required(),

                Forms\Components\TextInput::make('name.en')
                    ->label('Brand Name (English)')
                    ->required(),

                Forms\Components\FileUpload::make('logo')
                    ->label('الشعار')
                    ->image()
                    ->directory('brands/logos')
                    ->required(),

                Forms\Components\Toggle::make('is_active')
                    ->label('مفعل')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('الشعار')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم (AR)')
                    ->getStateUsing(fn ($record) => $record->name['ar'] ?? '-')
                    ->searchable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم (EN)')
                    ->getStateUsing(fn ($record) => $record->name['en'] ?? '-')
                    ->searchable(),

                Tables\Columns\BooleanColumn::make('is_active')->label('مفعل'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('أضيف بتاريخ')
                    ->dateTime('d-m-Y H:i'),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBrands::route('/'),
            'create' => Pages\CreateBrand::route('/create'),
            'edit' => Pages\EditBrand::route('/{record}/edit'),
        ];
    }
}
