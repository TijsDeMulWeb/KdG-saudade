<?php

namespace App\Filament\Resources\IdeaCards\Pages;

use App\Filament\Resources\IdeaCards\IdeaCardResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageIdeaCards extends ManageRecords
{
    protected static string $resource = IdeaCardResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
