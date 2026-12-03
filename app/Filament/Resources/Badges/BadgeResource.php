<?php

namespace App\Filament\Resources\Badges;

use App\Enums\BadgeMetric;
use App\Filament\Resources\Badges\Pages\ManageBadges;
use App\Filament\Support\IconOptions;
use App\Models\Badge;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BadgeResource extends Resource
{
    protected static ?string $model = Badge::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTrophy;

    protected static ?string $recordTitleAttribute = 'name';

    /** @return array<string, string> */
    public static function metricOptions(): array
    {
        $options = [];

        foreach (BadgeMetric::cases() as $metric) {
            $options[$metric->value] = $metric->label();
        }

        return $options;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('key')->required()->maxLength(40)->alphaDash()->unique()->disabledOn('edit'),
            TextInput::make('name')->required()->maxLength(60),
            TextInput::make('description')->required()->maxLength(160),
            Select::make('icon')->options(IconOptions::all())->required()->searchable(),
            Select::make('metric')->options(self::metricOptions())->required(),
            TextInput::make('threshold')->numeric()->integer()->minValue(1)->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('metric')->formatStateUsing(fn (BadgeMetric $state) => $state->label()),
                TextColumn::make('threshold'),
                TextColumn::make('users_count')->counts('users')->label('Awarded'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageBadges::route('/')];
    }
}
