<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Actions\Action;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('Order Info')
                ->schema([
                    TextEntry::make('id')->label('رقم الطلب'),
                    TextEntry::make('user.name')->label('العميل'),
                    TextEntry::make('status')->label('الحالة')->badge(),
                    TextEntry::make('total')->label('الإجمالي')->money('usd', true),
                    TextEntry::make('created_at')->label('التاريخ')->dateTime(),
                ])->columns(2),

            Section::make('Billing Address')
                ->schema([
                    TextEntry::make('billing_address.name')->label('الاسم'),
                    TextEntry::make('billing_address.email')->label('البريد'),
                    TextEntry::make('billing_address.phone')->label('الهاتف'),
                    TextEntry::make('billing_address.line1')->label('العنوان'),
                    TextEntry::make('billing_address.city')->label('المدينة'),
                    TextEntry::make('billing_address.country')->label('الدولة'),
                ])->columns(2),

            Section::make('Shipping Address')
                ->schema([
                    TextEntry::make('shipping_address.name')->label('الاسم'),
                    TextEntry::make('shipping_address.phone')->label('الهاتف'),
                    TextEntry::make('shipping_address.line1')->label('العنوان'),
                    TextEntry::make('shipping_address.city')->label('المدينة'),
                    TextEntry::make('shipping_address.country')->label('الدولة'),
                ])->columns(2),

            Section::make('Items')
                ->schema([
                    RepeatableEntry::make('items')
                        ->schema([
                            TextEntry::make('productVariant.name')->label('المنتج'),
                            TextEntry::make('qty')->label('الكمية'),
                            TextEntry::make('price')->label('السعر')->money('usd', true),
                        ])
                        ->columns(3),
                ]),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('download_invoice')
                ->label('تحميل الفاتورة')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn () => route('orders.invoice.download', $this->record->id)) // 👈 نربطه بالروت
                ->openUrlInNewTab(), // يفتح بلسان جديد
        ];
    }
}
