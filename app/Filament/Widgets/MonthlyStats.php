<?php

namespace App\Filament\Widgets;

use App\Models\Expense;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class MonthlyStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $thisMonth = now()->month;
        $thisYear = now()->year;

        $totalPenjualan = Transaction::whereYear('created_at', $thisYear)
            ->whereMonth('created_at', $thisMonth)
            ->sum('total');

        $totalModal = TransactionItem::whereHas('transaction', function ($query) use ($thisYear, $thisMonth) {
            $query->whereYear('created_at', $thisYear)
                ->whereMonth('created_at', $thisMonth);
        })->sum(DB::raw('qty * cost_price'));

        $totalPengeluaran = Expense::whereYear('date', $thisYear)
            ->whereMonth('date', $thisMonth)
            ->sum('amount');

        $labaKotor = $totalPenjualan - $totalModal;
        $labaBersih = $labaKotor - $totalPengeluaran;

        $margin = $totalPenjualan > 0 ? round(($labaBersih / $totalPenjualan) * 100, 1) : 0;

        return [
            Stat::make('Omzet Bulan Ini', 'Rp ' . number_format($totalPenjualan, 0, ',', '.'))
                ->description(now()->isoFormat('MMMM YYYY'))
                ->color('primary')
                ->icon('heroicon-o-currency-dollar'),
            
            Stat::make('Laba Kotor', 'Rp ' . number_format($labaKotor, 0, ',', '.'))
                ->description('Penjualan - Modal')
                ->color('info'),
            
            Stat::make('Laba Bersih', 'Rp ' . number_format($labaBersih, 0, ',', '.'))
                ->description('Margin: ' . $margin . '%')
                ->color($labaBersih >= 0 ? 'success' : 'danger')
                ->icon($labaBersih >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down'),
        ];
    }
}
