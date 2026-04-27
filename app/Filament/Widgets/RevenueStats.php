<?php

namespace App\Filament\Widgets;

use App\Models\Expense;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class RevenueStats extends BaseWidget
{
    protected function getStats(): array
    {
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();
        $thisMonth = now()->format('Y-m');

        // Today stats
        $totalPenjualanHariIni = Transaction::whereDate('created_at', $today)->sum('total');
        $totalModalHariIni = TransactionItem::whereHas('transaction', function ($query) use ($today) {
            $query->whereDate('created_at', $today);
        })->sum(DB::raw('qty * cost_price'));
        $totalPengeluaranHariIni = Expense::whereDate('date', $today)->sum('amount');
        $labaHariIni = $totalPenjualanHariIni - $totalModalHariIni - $totalPengeluaranHariIni;
        $totalTransaksiHariIni = Transaction::whereDate('created_at', $today)->count();

        // Yesterday for comparison
        $totalPenjualanKemarin = Transaction::whereDate('created_at', $yesterday)->sum('total');
        $pertumbuhan = $totalPenjualanKemarin > 0 
            ? round((($totalPenjualanHariIni - $totalPenjualanKemarin) / $totalPenjualanKemarin) * 100, 1)
            : null;

        // Monthly stats
        $totalPenjualanBulanIni = Transaction::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total');
        $totalLabaBulanIni = Transaction::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->get()
            ->sum(function ($t) {
                $modal = $t->items->sum(fn($item) => $item->qty * $item->cost_price);
                return $t->total - $modal;
            });
        $totalPengeluaranBulanIni = Expense::whereYear('date', now()->year)
            ->whereMonth('date', now()->month)
            ->sum('amount');
        $labaBersihBulanIni = $totalPenjualanBulanIni - $totalLabaBulanIni - $totalPengeluaranBulanIni;

        return [
            Stat::make('Omzet Hari Ini', 'Rp ' . number_format($totalPenjualanHariIni, 0, ',', '.'))
                ->description($pertumbuhan !== null 
                    ? ($pertumbuhan >= 0 ? '↑ ' : '↓ ') . abs($pertumbuhan) . '% vs kemarin'
                    : 'Data pertama')
                ->descriptionIcon($pertumbuhan !== null && $pertumbuhan >= 0 ? 'heroicon-m-trending-up' : 'heroicon-o-arrow-trending-down')
                ->color('success'),
            
            Stat::make('Laba Bersih Hari Ini', 'Rp ' . number_format($labaHariIni, 0, ',', '.'))
                ->description('Omzet - Modal - Pengeluaran')
                ->color($labaHariIni >= 0 ? 'success' : 'danger')
                ->chart([$labaHariIni >= 0 ? $labaHariIni : 0]),
            
            Stat::make('Total Transaksi Hari Ini', $totalTransaksiHariIni)
                ->description('Transaksi hari ini')
                ->color('primary')
                ->icon('heroicon-o-shopping-bag'),
        ];
    }
}
