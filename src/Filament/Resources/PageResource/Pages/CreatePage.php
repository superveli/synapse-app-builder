<?php

declare(strict_types=1);

namespace Synapse\AiPageBuilder\Filament\Resources\PageResource\Pages;

use Synapse\AiPageBuilder\Filament\Resources\PageResource;
use Synapse\AiPageBuilder\Support\PageDataMapper;
use Filament\Resources\Pages\CreateRecord;

class CreatePage extends CreateRecord
{
    protected static string $resource = PageResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return PageDataMapper::split($data);
    }
}
