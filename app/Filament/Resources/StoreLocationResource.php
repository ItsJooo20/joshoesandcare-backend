<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StoreLocationResource\Pages;
use App\Models\District;
use App\Models\Regency;
use App\Models\StoreLocation;
use App\Models\Village;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StoreLocationResource extends Resource
{
    protected static ?string $model = StoreLocation::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationGroup = 'Delivery';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Store Information')->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Textarea::make('address')
                    ->required()
                    ->rows(3),

                Forms\Components\Select::make('province_id')
                    ->relationship('province', 'name')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function (Set $set) {
                        $set('regency_id', null);
                        $set('district_id', null);
                        $set('village_id', null);
                    }),

                Forms\Components\Select::make('regency_id')
                    ->label('Regency')
                    ->options(function (Get $get) {
                        $provinceId = $get('province_id');
                        if (! $provinceId) {
                            return [];
                        }
                        $provinceCode = \App\Models\Province::find($provinceId)?->code;
                        return Regency::where('province_code', $provinceCode)
                            ->selectRaw("id, CONCAT(type, ' ', regency) as name")
                            ->pluck('name', 'id');
                    })
                    ->searchable()
                    ->live()
                    ->afterStateUpdated(function (Set $set) {
                        $set('district_id', null);
                        $set('village_id', null);
                    }),

                Forms\Components\Select::make('district_id')
                    ->label('District')
                    ->options(function (Get $get) {
                        $regencyId = $get('regency_id');
                        if (! $regencyId) {
                            return [];
                        }
                        $regencyCode = Regency::find($regencyId)?->code;
                        return District::where('regency_full_code', $regencyCode)
                            ->pluck('district', 'id');
                    })
                    ->searchable()
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('village_id', null)),

                Forms\Components\Select::make('village_id')
                    ->label('Village')
                    ->options(function (Get $get) {
                        $districtId = $get('district_id');
                        if (! $districtId) {
                            return [];
                        }
                        $districtFullCode = District::find($districtId)?->district_full_code;
                        return Village::where('district_full_code', $districtFullCode)
                            ->pluck('village', 'id');
                    })
                    ->searchable(),
            ])->columns(2),

            Forms\Components\Section::make('Coordinates & Delivery')->schema([
                Forms\Components\TextInput::make('latitude')
                    ->numeric()
                    ->step(0.0000001),

                Forms\Components\TextInput::make('longitude')
                    ->numeric()
                    ->step(0.0000001),

                Forms\Components\TextInput::make('max_delivery_distance_km')
                    ->required()
                    ->numeric()
                    ->default(20)
                    ->suffix('km')
                    ->helperText('Maximum delivery distance from store'),

                Forms\Components\Toggle::make('is_active')
                    ->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('address')
                    ->limit(50),
                Tables\Columns\TextColumn::make('max_delivery_distance_km')
                    ->suffix(' km')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStoreLocations::route('/'),
            'create' => Pages\CreateStoreLocation::route('/create'),
            'edit' => Pages\EditStoreLocation::route('/{record}/edit'),
        ];
    }
}
