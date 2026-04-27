<?php

namespace App\Filament\Resources\TableOrderResource\Pages;

use App\Filament\Resources\TableOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components;

class ViewTableOrder extends ViewRecord
{
    protected static string $resource = TableOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
