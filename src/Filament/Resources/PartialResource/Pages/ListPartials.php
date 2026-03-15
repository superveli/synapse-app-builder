<?php

declare(strict_types=1);

namespace Synapse\AiPageBuilder\Filament\Resources\PartialResource\Pages;

use Synapse\AiPageBuilder\Filament\Resources\PartialResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPartials extends ListRecords
{
    protected static string $resource = PartialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

