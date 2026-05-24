<?php

declare(strict_types=1);

namespace Synapse\AiPageBuilder\Filament\Resources\WatcherResource\Pages;

use Synapse\AiPageBuilder\Filament\Resources\WatcherResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWatchers extends ListRecords
{
    protected static string $resource = WatcherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

