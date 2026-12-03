<?php

namespace App\Filament\Resources\ExceptionLogs\Pages;

use App\Filament\Resources\ExceptionLogs\ExceptionLogResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageExceptionLogs extends ManageRecords
{
    protected static string $resource = ExceptionLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
