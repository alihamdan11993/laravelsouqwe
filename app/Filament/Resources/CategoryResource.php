<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';
    protected static ?string $navigationGroup = 'Catalog';
    protected static ?string $navigationLabel = 'الأقسام';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name.ar')
                ->label('اسم القسم (عربي)')
                ->required(),

            Forms\Components\TextInput::make('name.en')
                ->label('Category Name (English)')
                ->required(),

            Forms\Components\TextInput::make('slug.ar')
                ->label('Slug (AR)')
                ->required(),

            Forms\Components\TextInput::make('slug.en')
                ->label('Slug (EN)')
                ->required(),

            Forms\Components\Select::make('parent_id')
                ->label('القسم الأب')
                ->relationship('parent', 'name->ar')
                ->searchable()
                ->nullable(),

            Forms\Components\TextInput::make('position')
                ->numeric()
                ->default(0)
                ->label('الترتيب'),

            Forms\Components\Toggle::make('is_active')
                ->label('مفعل؟')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),

                Tables\Columns\TextColumn::make('name_ar')
                    ->label('الاسم (AR)')
                    ->getStateUsing(fn ($record) => $record->name['ar'] ?? '-')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('name_en')
                    ->label('الاسم (EN)')
                    ->getStateUsing(fn ($record) => $record->name['en'] ?? '-')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('parent_id')
                    ->label('القسم الأب')
                    ->getStateUsing(fn ($record) => $record->parent?->name['ar'] ?? '-'),

                Tables\Columns\BooleanColumn::make('is_active')
                    ->label('مفعل'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإضافة')
                    ->dateTime('d-m-Y H:i'),
            ])
            ->defaultSort('position')
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
