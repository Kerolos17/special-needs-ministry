<?php

namespace App\Filament\Resources\ScheduledVisitResource\Pages;

use App\Filament\Resources\ScheduledVisitResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListScheduledVisits extends ListRecords
{
    protected static string $resource = ScheduledVisitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
