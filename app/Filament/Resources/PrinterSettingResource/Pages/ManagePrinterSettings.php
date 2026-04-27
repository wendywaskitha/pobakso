<?php

namespace App\Filament\Resources\PrinterSettingResource\Pages;

use App\Filament\Resources\PrinterSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManagePrinterSettings extends ManageRecords
{
    protected static string $resource = PrinterSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
