<?php

namespace App\Filament\Widgets;

use App\Models\Menu;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class TopMenuWidget extends TableWidget
{
    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Menu::query()
                    ->withCount(['transactionItems as total_qty' => function ($query) {
                        $query->select(DB::raw('COALESCE(SUM(qty), 0)'));
                    }])
                    ->withSum(['transactionItems as total_sales' => function ($query) {
                        $query->select(DB::raw('COALESCE(SUM(subtotal), 0)'));
                    }], 'subtotal')
                    ->orderByDesc('total_qty')
                    ->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Menu')
                    ->weight('bold')
                    ->icon('heroicon-o-fire')
                    ->iconColor('warning'),
                Tables\Columns\TextColumn::make('total_qty')
                    ->label('Terjual')
                    ->badge()
                    ->color('success')
                    ->alignCenter()
                    ->default(0),
                Tables\Columns\TextColumn::make('total_sales')
                    ->label('Total Penjualan')
                    ->money('IDR')
                    ->weight('bold')
                    ->default(0),
            ])
            ->paginated(false)
            ->headerActions([])
            ->actions([])
            ->bulkActions([]);
    }
}
