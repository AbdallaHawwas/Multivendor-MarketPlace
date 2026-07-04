<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerAdResource\Pages;
use App\Models\BannerAd;
use App\Repositories\Contracts\BannerAdRepositoryInterface;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BannerAdResource extends Resource
{
    protected static ?string $model = BannerAd::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-photo';

    protected static string | \UnitEnum | null $navigationGroup = 'Marketing';

    public static function getEloquentQuery(): Builder
    {
        return app(BannerAdRepositoryInterface::class)->query()->with(['category', 'city']);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('title')->required(),
                Forms\Components\TextInput::make('image')->required()->url(),
                Forms\Components\TextInput::make('url')->url(),
                Forms\Components\Select::make('placement')
                    ->options([
                        'home_hero' => 'Home hero',
                        'home_sidebar' => 'Home sidebar',
                        'category_top' => 'Category top',
                        'listing_sidebar' => 'Listing sidebar',
                    ])
                    ->required(),
                Forms\Components\Select::make('category_id')->relationship('category', 'name_en')->nullable(),
                Forms\Components\Select::make('city_id')->relationship('city', 'name_en')->nullable(),
                Forms\Components\DateTimePicker::make('starts_at'),
                Forms\Components\DateTimePicker::make('ends_at'),
                Forms\Components\Toggle::make('is_active')->default(true),
                Forms\Components\TextInput::make('sort_order')->numeric()->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title'),
                Tables\Columns\TextColumn::make('placement'),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
                Tables\Columns\TextColumn::make('starts_at')->dateTime(),
                Tables\Columns\TextColumn::make('ends_at')->dateTime(),
                Tables\Columns\TextColumn::make('impressions'),
                Tables\Columns\TextColumn::make('clicks'),
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBannerAds::route('/'),
            'create' => Pages\CreateBannerAd::route('/create'),
            'edit' => Pages\EditBannerAd::route('/{record}/edit'),
        ];
    }
}
