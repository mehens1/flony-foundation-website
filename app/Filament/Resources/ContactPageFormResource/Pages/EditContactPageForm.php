<?php

namespace App\Filament\Resources\ContactPageFormResource\Pages;

use App\Filament\Resources\ContactPageFormResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditContactPageForm extends EditRecord
{
    protected static string $resource = ContactPageFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
