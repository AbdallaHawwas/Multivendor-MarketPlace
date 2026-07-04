<?php

namespace App\Filament\Resources\CategoryResource\RelationManagers;

use Filament\Actions;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class AttributesRelationManager extends RelationManager
{
    protected static string $relationship = 'attributes';

    protected static ?string $title = 'Category attributes';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('name_en')->required(),
                Forms\Components\TextInput::make('name_ar')->required(),
                Forms\Components\TextInput::make('slug')
                    ->dehydrateStateUsing(fn (?string $state, Get $get) => $state ?: Str::slug($get('name_en'))),
                Forms\Components\Select::make('type')
                    ->options([
                        'text' => 'Text',
                        'number' => 'Number',
                        'select' => 'Select',
                        'boolean' => 'Boolean',
                    ])
                    ->required(),
                Forms\Components\TagsInput::make('options')->placeholder('Options for select type'),
                Forms\Components\Toggle::make('is_required'),
                Forms\Components\Toggle::make('is_filterable')->default(true),
                Forms\Components\TextInput::make('sort_order')->numeric()->default(0),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name_en'),
                Tables\Columns\TextColumn::make('type'),
                Tables\Columns\IconColumn::make('is_required')->boolean(),
                Tables\Columns\TextColumn::make('sort_order'),
            ])
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ]);
    }
}
