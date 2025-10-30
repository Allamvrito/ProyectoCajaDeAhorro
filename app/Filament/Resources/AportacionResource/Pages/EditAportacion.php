<?php

namespace App\Filament\Resources\AportacionResource\Pages;

use App\Filament\Resources\AportacionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAportacion extends EditRecord
{
    protected static string $resource = AportacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
