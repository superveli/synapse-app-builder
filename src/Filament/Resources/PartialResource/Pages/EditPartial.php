<?php

declare(strict_types=1);

namespace Synapse\AiPageBuilder\Filament\Resources\PartialResource\Pages;

use Synapse\AiPageBuilder\Filament\Resources\PartialResource;
use Synapse\AiPageBuilder\Support\PartialDataMapper;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPartial extends EditRecord
{
    protected static string $resource = PartialResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return PartialDataMapper::merge($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return PartialDataMapper::split($data);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

