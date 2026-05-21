<?php

declare(strict_types=1);

namespace Synapse\AiPageBuilder\Filament\Resources\ScheduleResource\Pages;

use Synapse\AiPageBuilder\Filament\Resources\ScheduleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSchedule extends CreateRecord
{
    protected static string $resource = ScheduleResource::class;
}

