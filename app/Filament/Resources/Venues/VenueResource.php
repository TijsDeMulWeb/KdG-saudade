<?php

namespace App\Filament\Resources\Venues;

use App\Filament\Resources\Venues\Pages\ManageVenues;
use App\Models\Plan;
use App\Models\Venue;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class VenueResource extends Resource
{
    protected static ?string $model = Venue::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(80),
            Textarea::make('description')->required()->maxLength(2000),
            TextInput::make('address')->required()->maxLength(160),
            TextInput::make('latitude')->numeric()->required()->minValue(-90)->maxValue(90),
            TextInput::make('longitude')->numeric()->required()->minValue(-180)->maxValue(180),
            Select::make('plan_id')
                ->relationship('plan', 'name', fn (Builder $query) => $query->where('audience', Plan::VENUE))
                ->required(),
            Select::make('categories')->relationship('categories', 'name')->multiple()->preload()->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('owner.email')->searchable(),
                TextColumn::make('plan.name')->badge(),
                TextColumn::make('events_count')->counts('events')->label('Events')->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageVenues::route('/')];
    }
}
