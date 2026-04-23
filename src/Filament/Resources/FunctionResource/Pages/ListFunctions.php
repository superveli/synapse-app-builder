<?php

declare(strict_types=1);

namespace Synapse\AiPageBuilder\Filament\Resources\FunctionResource\Pages;

use Synapse\AiPageBuilder\Filament\Resources\FunctionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFunctions extends ListRecords
{
    protected static string $resource = FunctionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

