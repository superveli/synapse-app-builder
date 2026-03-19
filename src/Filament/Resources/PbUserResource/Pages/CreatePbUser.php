<?php

declare(strict_types=1);

namespace Synapse\AiPageBuilder\Filament\Resources\PbUserResource\Pages;

use Synapse\AiPageBuilder\Filament\Resources\PbUserResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePbUser extends CreateRecord
{
    protected static string $resource = PbUserResource::class;
}

