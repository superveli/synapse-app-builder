<?php

declare(strict_types=1);

namespace Synapse\AiPageBuilder\Filament\Resources\PartialResource\Pages;

use Synapse\AiPageBuilder\Filament\Resources\PartialResource;
use Synapse\AiPageBuilder\Support\PartialDataMapper;
use Filament\Resources\Pages\CreateRecord;

class CreatePartial extends CreateRecord
{
    protected static string $resource = PartialResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return PartialDataMapper::split($data);
    }
}

