<?php

namespace App\Filament\Resources\TableOrderResource\Pages;

use App\Filament\Resources\TableOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTableOrders extends ListRecords
{
    protected static string $resource = TableOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
