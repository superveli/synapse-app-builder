<?php

declare(strict_types=1);

namespace Synapse\AiPageBuilder\Filament\Resources\WatcherResource\Pages;

use Synapse\AiPageBuilder\Filament\Resources\WatcherResource;
use Filament\Resources\Pages\CreateRecord;

class CreateWatcher extends CreateRecord
{
    protected static string $resource = WatcherResource::class;

    /**
     * @param  array<string,mixed>  $data
     * @return array<string,mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return WatcherResource::normalizeConfig($data);
    }
}
