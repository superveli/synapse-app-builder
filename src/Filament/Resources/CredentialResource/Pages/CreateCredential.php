<?php

declare(strict_types=1);

namespace Synapse\AiPageBuilder\Filament\Resources\CredentialResource\Pages;

use Synapse\AiPageBuilder\Filament\Resources\CredentialResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCredential extends CreateRecord
{
    protected static string $resource = CredentialResource::class;
}
