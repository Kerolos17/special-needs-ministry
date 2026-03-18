<?php

namespace App\Filament\Resources\CriticalCaseResource\Pages;

use App\Filament\Resources\CriticalCaseResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCriticalCases extends ListRecords
{
    protected static string $resource = CriticalCaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
