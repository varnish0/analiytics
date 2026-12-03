<?php

namespace App\Filament\Resources\ActiveSessions\Pages;

use App\Filament\Resources\ActiveSessions\ActiveSessionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageActiveSessions extends ManageRecords
{
    protected static string $resource = ActiveSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
