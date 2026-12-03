<?php

namespace App\Filament\Resources\Plans;

use App\Enums\PlanFeature;
use App\Filament\Resources\Plans\Pages\ManagePlans;
use App\Models\Plan;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Arr;

class PlanResource extends Resource
{
    protected static ?string $model = Plan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static ?string $recordTitleAttribute = 'name';

    /** @return array<string, string> */
    public static function featureOptions(): array
    {
        $options = [];

        foreach (PlanFeature::cases() as $feature) {
            $options[$feature->value] = $feature->label();
        }

        return $options;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(40),
            TextInput::make('price_in_cents')->label('Price a month, in cents')->numeric()->integer()->minValue(0)->required(),
            CheckboxList::make('features')->options(self::featureOptions()),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name'),
                TextColumn::make('audience')->badge(),
                TextColumn::make('price_in_cents')->label('Price')->money('EUR', divideBy: 100),
                TextColumn::make('permissions.name')->label('Features')->badge()->wrap(),
            ])
            ->recordActions([
                EditAction::make()
                    ->mutateRecordDataUsing(fn (array $data, Plan $record) => [
                        ...$data,
                        'features' => $record->getPermissionNames()->all(),
                    ])
                    ->using(function (Plan $record, array $data) {
                        $record->update(Arr::except($data, 'features'));
                        $record->syncPermissions($data['features']);

                        return $record;
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManagePlans::route('/')];
    }
}
