<?php

namespace App\Filament\Resources;

use App\Enums\ReportStatus;
use App\Filament\Resources\ReportResource\Pages;
use App\Models\Report;
use App\Repositories\Contracts\ReportRepositoryInterface;
use App\Services\ModerationService;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ReportResource extends Resource
{
    protected static ?string $model = Report::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-flag';

    protected static string | \UnitEnum | null $navigationGroup = 'Moderation';

    protected static ?int $navigationSort = 10;

    public static function getEloquentQuery(): Builder
    {
        return app(ReportRepositoryInterface::class)
            ->query()
            ->with(['reporter', 'reportable']);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('reason')->disabled(),
                Forms\Components\Textarea::make('description')->disabled(),
                Forms\Components\Textarea::make('resolution_notes'),
                Forms\Components\Select::make('status')
                    ->options(collect(ReportStatus::cases())->mapWithKeys(fn ($s) => [$s->value => ucfirst($s->value)])),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id'),
                Tables\Columns\TextColumn::make('reporter.name'),
                Tables\Columns\TextColumn::make('reportable_type')->label('Type'),
                Tables\Columns\TextColumn::make('reason'),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(collect(ReportStatus::cases())->mapWithKeys(fn ($s) => [$s->value => ucfirst($s->value)]))
                    ->default(ReportStatus::Pending->value),
            ])
            ->actions([
                Actions\Action::make('resolve')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn (Report $record) => $record->status === ReportStatus::Pending)
                    ->schema([
                        Forms\Components\Textarea::make('notes')->required(),
                    ])
                    ->action(function (Report $record, array $data) {
                        app(ModerationService::class)->resolveReport(
                            $record,
                            Auth::user(),
                            $data['notes'],
                        );
                    }),
                Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReports::route('/'),
            'edit' => Pages\EditReport::route('/{record}/edit'),
        ];
    }
}
