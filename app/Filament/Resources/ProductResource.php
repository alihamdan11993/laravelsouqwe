<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationGroup = 'Catalog';
    protected static ?string $navigationLabel = 'Products';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // ✅ الأساسيات
                Forms\Components\Section::make('Basic Information')
                    ->schema([
                        Forms\Components\TextInput::make('name.ar')
                            ->label('اسم المنتج (عربي)')
                            ->required(),

                        Forms\Components\TextInput::make('name.en')
                            ->label('Product Name (English)')
                            ->required(),

                        Forms\Components\TextInput::make('slug.ar')
                            ->label('Slug (AR)')
                            ->required(),

                        Forms\Components\TextInput::make('slug.en')
                            ->label('Slug (EN)')
                            ->required(),

                        // ✅ اختيار الأقسام (Many-to-Many)
                        Forms\Components\Select::make('categories')
                            ->label('الأقسام')
                            ->relationship('categories', 'id')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->name['ar'] ?? '-')
                            ->multiple()
                            ->required()
                            ->preload()
                            ->searchable(),

                        Forms\Components\Toggle::make('is_active')
                            ->label('مفعل')
                            ->default(true),

                        Forms\Components\Select::make('type')
                            ->label('نوع المنتج')
                            ->options([
                                'simple' => 'Simple',
                                'variable' => 'Variable',
                            ])
                            ->default('simple')
                            ->required(),
                    ])->columns(2),

                // ✅ الصور
                Forms\Components\Section::make('Media')
                    ->schema([
                        Forms\Components\FileUpload::make('main_image')
                            ->label('الصورة الرئيسية')
                            ->image()
                            ->directory('products/main')
                            ->required(),

                        Forms\Components\FileUpload::make('gallery')
                            ->label('معرض الصور')
                            ->image()
                            ->multiple()
                            ->directory('products/gallery'),
                    ])->columns(2),

                // ✅ الوصف
                Forms\Components\Section::make('Description')
                    ->schema([
                        Forms\Components\RichEditor::make('description.ar')
                            ->label('الوصف (عربي)')
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('description.en')
                            ->label('Description (English)')
                            ->columnSpanFull(),
                    ]),

                // ✅ السعر والمخزون
                Forms\Components\Section::make('Pricing & Stock')
                    ->schema([
                        Forms\Components\TextInput::make('price')
                            ->label('السعر')
                            ->numeric()
                            ->required(),

                        Forms\Components\TextInput::make('discount_price')
                            ->label('سعر بعد الخصم')
                            ->numeric()
                            ->nullable(),

                        Forms\Components\TextInput::make('stock')
                            ->label('الكمية المتوفرة')
                            ->numeric()
                            ->default(0),

                        Forms\Components\TextInput::make('sku')
                            ->label('SKU')
                            ->unique(ignoreRecord: true),

                        Forms\Components\TextInput::make('barcode')
                            ->label('الباركود')
                            ->nullable(),
                    ])->columns(3),

                // ✅ معلومات إضافية
                Forms\Components\Section::make('Additional Info')
                    ->schema([
                        Forms\Components\Select::make('brand_id')
                            ->label('العلامة التجارية')
                            ->relationship('brand', 'name->ar')
                            ->searchable(),

                        Forms\Components\TagsInput::make('tags')
                            ->label('الوسوم'),

                        Forms\Components\Select::make('status')
                            ->label('الحالة')
                            ->options([
                                'new' => 'جديد',
                                'featured' => 'مميز',
                                'normal' => 'عادي',
                            ])
                            ->default('normal'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('main_image')->label('صورة'),

                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم (AR)')
                    ->getStateUsing(fn ($record) => $record->name['ar'] ?? '-')
                    ->searchable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم (EN)')
                    ->getStateUsing(fn ($record) => $record->name['en'] ?? '-')
                    ->searchable(),

                // ✅ عرض الأقسام المرتبطة
                Tables\Columns\TextColumn::make('categories')
                    ->label('الأقسام')
                    ->formatStateUsing(function ($state) {
                        if (!$state) return '-';
                        return collect($state)->map(fn ($cat) => $cat->name['ar'] ?? '')->join(', ');
                    })
                    ->limit(50),

                Tables\Columns\TextColumn::make('price')->label('السعر')->money('USD'),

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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
