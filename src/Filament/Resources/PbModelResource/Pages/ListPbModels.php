<?php

declare(strict_types=1);

namespace Synapse\AiPageBuilder\Filament\Resources\PbModelResource\Pages;

use Synapse\AiPageBuilder\Filament\Resources\PbModelResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPbModels extends ListRecords
{
    protected static string $resource = PbModelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
