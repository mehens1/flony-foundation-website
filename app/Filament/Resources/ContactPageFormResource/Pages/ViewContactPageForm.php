<?php

namespace App\Filament\Resources\ContactPageFormResource\Pages;

use App\Filament\Resources\ContactPageFormResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewContactPageForm extends ViewRecord
{
    protected static string $resource = ContactPageFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
