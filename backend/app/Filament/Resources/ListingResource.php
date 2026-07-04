<?php

namespace App\Filament\Resources;

use App\Actions\Listing\ApproveListingAction;
use App\Enums\ListingStatus;
use App\Filament\Resources\ListingResource\Pages;
use App\Models\Listing;
use App\Repositories\Contracts\ListingRepositoryInterface;
use App\Services\ModerationService;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ListingResource extends Resource
{
    protected static ?string $model = Listing::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static string | \UnitEnum | null $navigationGroup = 'Marketplace';

    protected static ?int $navigationSort = 1;

    public static function getEloquentQuery(): Builder
    {
        return app(ListingRepositoryInterface::class)
            ->query()
            ->with(['user', 'category', 'city', 'images']);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('title')->required()->maxLength(255),
                Forms\Components\Select::make('status')
                    ->options(collect(ListingStatus::cases())->mapWithKeys(fn ($s) => [$s->value => ucfirst($s->value)])),
                Forms\Components\Textarea::make('rejection_reason')->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('title')->searchable()->limit(40),
                Tables\Columns\TextColumn::make('user.name')->label('Seller'),
                Tables\Columns\TextColumn::make('category.name_en')->label('Category'),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('price')->money(fn ($record) => $record->currency),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(collect(ListingStatus::cases())->mapWithKeys(fn ($s) => [$s->value => ucfirst($s->value)]))
                    ->default(ListingStatus::Pending->value),
            ])
            ->actions([
                Actions\Action::make('approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Listing $record) => $record->status === ListingStatus::Pending)
                    ->requiresConfirmation()
                    ->action(fn (Listing $record) => app(ApproveListingAction::class)->execute($record)),
                Actions\Action::make('reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Listing $record) => $record->status === ListingStatus::Pending)
                    ->schema([
                        Forms\Components\Textarea::make('reason')->required(),
                    ])
                    ->action(function (Listing $record, array $data) {
                        app(ModerationService::class)->reject($record, $data['reason']);
                    }),
                Actions\EditAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListListings::route('/'),
            'edit' => Pages\EditListing::route('/{record}/edit'),
        ];
    }
}
