<?php

namespace App\Filament\Widgets;

use App\Models\Table;
use App\Models\TableOrder;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Blade;

class TableMonitoringWidget extends Widget
{
    protected int|string|array $columnSpan = 'full';

    protected static string $view = 'filament.widgets.table-monitoring-widget';

    protected static ?int $sort = 1;

    public function render(): \Illuminate\Contracts\View\View
    {
        $tables = Table::with('activeOrder')->get();
        $availableCount = $tables->where('status', 'available')->count();
        $occupiedCount = $tables->where('status', 'occupied')->count();
        $totalCount = $tables->count();
        $activeOrders = TableOrder::where('status', 'active')->count();

        return view(static::$view, [
            'tables' => $tables,
            'availableCount' => $availableCount,
            'occupiedCount' => $occupiedCount,
            'totalCount' => $totalCount,
            'activeOrders' => $activeOrders,
        ]);
    }
}
