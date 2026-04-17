<?php

declare(strict_types=1);

namespace Synapse\AiPageBuilder\Filament\Resources\RecordRevisionResource\Pages;

use Synapse\AiPageBuilder\Filament\Resources\RecordRevisionResource;
use Filament\Resources\Pages\ListRecords;

class ListRecordRevisions extends ListRecords
{
    protected static string $resource = RecordRevisionResource::class;
}

