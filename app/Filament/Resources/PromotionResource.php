<?php

namespace App\Filament\Resources;

use App\Enums\PromotionType;
use App\Filament\Resources\PromotionResource\Pages;
use App\Models\Promotion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PromotionResource extends Resource
{
    protected static ?string $model = Promotion::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';

    protected static ?string $navigationGroup = 'Marketing';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Promotion Details')->schema([
                Forms\Components\TextInput::make('code')
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true)
                    ->helperText('Unique promotion code'),

                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Textarea::make('description')
                    ->rows(2),

                Forms\Components\Select::make('type')
                    ->options(PromotionType::class)
                    ->required(),

                Forms\Components\TextInput::make('value')
                    ->numeric()
                    ->default(0)
                    ->helperText('Percentage or fixed amount'),
            ])->columns(2),

            Forms\Components\Section::make('Conditions (JSON)')->schema([
                Forms\Components\KeyValue::make('conditions')
                    ->label('Conditions')
                    ->helperText('min_items, max_distance_km, min_purchase, applicable_categories (comma-separated IDs)'),
            ]),

            Forms\Components\Section::make('Validity & Usage')->schema([
                Forms\Components\TextInput::make('usage_limit')
                    ->numeric()
                    ->nullable()
                    ->helperText('Leave empty for unlimited'),

                Forms\Components\TextInput::make('used_count')
                    ->numeric()
                    ->default(0)
                    ->disabled(),

                Forms\Components\DatePicker::make('valid_from'),

                Forms\Components\DatePicker::make('valid_until'),

                Forms\Components\Toggle::make('is_active')
                    ->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge(),
                Tables\Columns\TextColumn::make('value')
                    ->sortable(),
                Tables\Columns\TextColumn::make('used_count')
                    ->label('Used')
                    ->sortable(),
                Tables\Columns\TextColumn::make('usage_limit')
                    ->label('Limit')
                    ->default('∞'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('valid_until')
                    ->date(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options(PromotionType::class),
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPromotions::route('/'),
            'create' => Pages\CreatePromotion::route('/create'),
            'edit' => Pages\EditPromotion::route('/{record}/edit'),
        ];
    }
}
