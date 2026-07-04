<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VendorResource\Pages;
use App\Models\Vendor;
use App\Repositories\Contracts\VendorRepositoryInterface;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class VendorResource extends Resource
{
    protected static ?string $model = Vendor::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-building-storefront';

    protected static string | \UnitEnum | null $navigationGroup = 'Users';

    public static function getEloquentQuery(): Builder
    {
        return app(VendorRepositoryInterface::class)
            ->query()
            ->with(['user', 'subscriptionPlan', 'city']);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('business_name')->required(),
                Forms\Components\Toggle::make('is_verified'),
                Forms\Components\Toggle::make('is_active'),
                Forms\Components\Select::make('subscription_plan_id')
                    ->relationship('subscriptionPlan', 'name_en'),
                Forms\Components\DateTimePicker::make('subscription_expires_at'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('business_name')->searchable(),
                Tables\Columns\TextColumn::make('user.name')->label('Owner'),
                Tables\Columns\IconColumn::make('is_verified')->boolean(),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
                Tables\Columns\TextColumn::make('subscriptionPlan.name_en')->label('Plan'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_verified')->label('ID verified'),
            ])
            ->actions([
                Actions\Action::make('verify_id')
                    ->label('Verify ID')
                    ->icon('heroicon-o-identification')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Vendor $record) => ! $record->is_verified)
                    ->action(fn (Vendor $record) => app(VendorRepositoryInterface::class)->update($record, ['is_verified' => true])),
                Actions\Action::make('revoke_verification')
                    ->color('danger')
                    ->visible(fn (Vendor $record) => $record->is_verified)
                    ->action(fn (Vendor $record) => app(VendorRepositoryInterface::class)->update($record, ['is_verified' => false])),
                Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVendors::route('/'),
            'edit' => Pages\EditVendor::route('/{record}/edit'),
        ];
    }
}
