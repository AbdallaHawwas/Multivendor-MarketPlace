<?php

namespace App\Filament\Resources;

use App\Enums\UserRole;
use App\Enums\UserType;
use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-users';

    protected static string | \UnitEnum | null $navigationGroup = 'Users';

    public static function getEloquentQuery(): Builder
    {
        return app(UserRepositoryInterface::class)->query()->with('city');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('name')->required(),
                Forms\Components\TextInput::make('email')->email()->required(),
                Forms\Components\TextInput::make('phone'),
                Forms\Components\Select::make('role')
                    ->options(collect(UserRole::cases())->mapWithKeys(fn ($r) => [$r->value => ucfirst($r->value)])),
                Forms\Components\Select::make('type')
                    ->options(collect(UserType::cases())->mapWithKeys(fn ($t) => [$t->value => ucfirst($t->value)])),
                Forms\Components\Toggle::make('is_verified'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('email')->searchable(),
                Tables\Columns\TextColumn::make('phone'),
                Tables\Columns\TextColumn::make('role')->badge(),
                Tables\Columns\IconColumn::make('is_verified')->boolean(),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->actions([
                Actions\Action::make('verify')
                    ->icon('heroicon-o-check-badge')
                    ->action(fn (User $record) => app(UserRepositoryInterface::class)->update($record, ['is_verified' => true]))
                    ->visible(fn (User $record) => ! $record->is_verified),
                Actions\Action::make('suspend')
                    ->icon('heroicon-o-no-symbol')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(fn (User $record) => app(UserRepositoryInterface::class)->update($record, [
                        'is_verified' => false,
                        'reputation_score' => 0,
                    ])),
                Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
