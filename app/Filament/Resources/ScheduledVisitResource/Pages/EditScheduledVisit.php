<?php

namespace App\Filament\Resources\ScheduledVisitResource\Pages;

use App\Filament\Resources\ScheduledVisitResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditScheduledVisit extends EditRecord
{
    protected static string $resource = ScheduledVisitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
