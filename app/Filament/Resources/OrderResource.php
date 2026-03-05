<?php

namespace App\Filament\Resources;

use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use App\Services\OrderService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationGroup = 'Orders';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Order Details')->schema([
                Forms\Components\TextInput::make('order_number')
                    ->disabled(),

                Forms\Components\Select::make('status')
                    ->options(OrderStatus::class)
                    ->required(),

                Forms\Components\Select::make('delivery_type')
                    ->options(DeliveryType::class)
                    ->disabled(),

                Forms\Components\TextInput::make('subtotal')
                    ->prefix('Rp')
                    ->disabled(),

                Forms\Components\TextInput::make('delivery_fee')
                    ->prefix('Rp')
                    ->disabled(),

                Forms\Components\TextInput::make('discount_amount')
                    ->prefix('Rp')
                    ->disabled(),

                Forms\Components\TextInput::make('total_amount')
                    ->prefix('Rp')
                    ->disabled(),
            ])->columns(2),

            Forms\Components\Section::make('Admin Notes')->schema([
                Forms\Components\Textarea::make('admin_notes')
                    ->rows(3),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('delivery_type')
                    ->badge(),
                Tables\Columns\TextColumn::make('total_amount')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (OrderStatus $state): string => $state->color()),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(OrderStatus::class),
                Tables\Filters\SelectFilter::make('delivery_type')
                    ->options(DeliveryType::class),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('updateStatus')
                    ->label('Update Status')
                    ->icon('heroicon-o-arrow-path')
                    ->form([
                        Forms\Components\Select::make('status')
                            ->options(OrderStatus::class)
                            ->required(),
                    ])
                    ->action(function (Order $record, array $data) {
                        $record->update(['status' => $data['status']]);

                        $status = OrderStatus::from($data['status']);
                        if ($status === OrderStatus::Completed) {
                            $record->update(['completed_at' => now()]);
                        }

                        app(OrderService::class)->createTransactionHistory(
                            $record->id,
                            'status_updated',
                            "Order status updated to {$status->label()}"
                        );
                    }),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Order Information')->schema([
                Infolists\Components\TextEntry::make('order_number'),
                Infolists\Components\TextEntry::make('user.name')->label('Customer'),
                Infolists\Components\TextEntry::make('status')->badge(),
                Infolists\Components\TextEntry::make('delivery_type')->badge(),
                Infolists\Components\TextEntry::make('created_at')->dateTime(),
            ])->columns(3),

            Infolists\Components\Section::make('Pickup Address')->schema([
                Infolists\Components\TextEntry::make('pickup_recipient_name'),
                Infolists\Components\TextEntry::make('pickup_recipient_phone'),
                Infolists\Components\TextEntry::make('pickup_full_address'),
                Infolists\Components\TextEntry::make('pickup_notes'),
            ])->columns(2),

            Infolists\Components\Section::make('Return Address')->schema([
                Infolists\Components\TextEntry::make('return_recipient_name'),
                Infolists\Components\TextEntry::make('return_recipient_phone'),
                Infolists\Components\TextEntry::make('return_full_address'),
                Infolists\Components\TextEntry::make('return_notes'),
            ])->columns(2),

            Infolists\Components\Section::make('Pricing')->schema([
                Infolists\Components\TextEntry::make('subtotal')->money('IDR'),
                Infolists\Components\TextEntry::make('delivery_fee')->money('IDR'),
                Infolists\Components\TextEntry::make('discount_amount')->money('IDR'),
                Infolists\Components\TextEntry::make('total_amount')->money('IDR')->weight('bold'),
                Infolists\Components\TextEntry::make('promotion_code')->default('-'),
            ])->columns(3),
        ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
