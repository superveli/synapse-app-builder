<?php

declare(strict_types=1);

namespace Synapse\AiPageBuilder\Filament\Resources\PbUserResource\Pages;

use Synapse\AiPageBuilder\Filament\Resources\PbUserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPbUser extends EditRecord
{
    protected static string $resource = PbUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
