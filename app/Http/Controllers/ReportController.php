<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\TableOrder;
use App\Models\TableOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function daily(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        // Take away transactions (paginated)
        $transactions = Transaction::with(['items.menu', 'user'])
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'desc')
            ->paginate(25)
            ->withQueryString();

        // Dine-in orders (paginated)
        $dineInOrders = TableOrder::with(['items.menu', 'user', 'table'])
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'desc')
            ->paginate(25)
            ->withQueryString();

        // Calculate totals (separate queries for stats, not affected by pagination)
        $totalPenjualanTakeAway = Transaction::whereDate('created_at', $date)->sum('total');
        $totalPenjualanDineIn = TableOrder::whereDate('created_at', $date)->sum('total');
        $totalPenjualan = $totalPenjualanTakeAway + $totalPenjualanDineIn;

        $totalModalTakeAway = TransactionItem::whereHas('transaction', function ($q) use ($date) {
            $q->whereDate('created_at', $date);
        })->sum(DB::raw('qty * cost_price'));

        $totalModalDineIn = TableOrderItem::whereHas('tableOrder', function ($q) use ($date) {
            $q->whereDate('created_at', $date);
        })->sum(DB::raw('qty * cost_price'));

        $totalModal = $totalModalTakeAway + $totalModalDineIn;

        $totalPengeluaran = Expense::whereDate('date', $date)->sum('amount');
        $labaKotor = $totalPenjualan - $totalModal;
        $labaBersih = $labaKotor - $totalPengeluaran;

        // Expenses (paginated)
        $expenses = Expense::whereDate('date', $date)
            ->orderBy('created_at', 'desc')
            ->paginate(25)
            ->withQueryString();

        // Hourly breakdown (both take away and dine-in)
        $hourlySalesTakeAway = Transaction::whereDate('created_at', $date)
            ->select(DB::raw('HOUR(created_at) as hour'), DB::raw('SUM(total) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        $hourlySalesDineIn = TableOrder::whereDate('created_at', $date)
            ->select(DB::raw('HOUR(created_at) as hour'), DB::raw('SUM(total) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        // Merge hourly data
        $hourlySales = [];
        for ($hour = 0; $hour < 24; $hour++) {
            $takeAwayHour = $hourlySalesTakeAway->firstWhere('hour', $hour);
            $dineInHour = $hourlySalesDineIn->firstWhere('hour', $hour);

            $total = ($takeAwayHour->total ?? 0) + ($dineInHour->total ?? 0);
            $count = ($takeAwayHour->count ?? 0) + ($dineInHour->count ?? 0);

            if ($total > 0) {
                $hourlySales[] = (object)[
                    'hour' => $hour,
                    'total' => $total,
                    'count' => $count
                ];
            }
        }

        // Top categories today (combined)
        $categoriesTakeAway = TransactionItem::whereHas('transaction', function ($q) use ($date) {
                $q->whereDate('created_at', $date);
            })
            ->join('menus', 'transaction_items.menu_id', '=', 'menus.id')
            ->join('categories', 'menus.category_id', '=', 'categories.id')
            ->select('categories.name', 'categories.color', DB::raw('SUM(transaction_items.qty) as total_qty'), DB::raw('SUM(transaction_items.subtotal) as total_sales'))
            ->groupBy('categories.id', 'categories.name', 'categories.color')
            ->get();

        $categoriesDineIn = TableOrderItem::whereHas('tableOrder', function ($q) use ($date) {
                $q->whereDate('created_at', $date);
            })
            ->join('menus', 'table_order_items.menu_id', '=', 'menus.id')
            ->join('categories', 'menus.category_id', '=', 'categories.id')
            ->select('categories.name', 'categories.color', DB::raw('SUM(table_order_items.qty) as total_qty'), DB::raw('SUM(table_order_items.subtotal) as total_sales'))
            ->groupBy('categories.id', 'categories.name', 'categories.color')
            ->get();

        $allCategories = [];
        foreach ($categoriesTakeAway as $cat) {
            $allCategories[$cat->name] = [
                'name' => $cat->name,
                'color' => $cat->color,
                'total_qty' => (int) $cat->total_qty,
                'total_sales' => (int) $cat->total_sales,
            ];
        }
        foreach ($categoriesDineIn as $cat) {
            if (isset($allCategories[$cat->name])) {
                $allCategories[$cat->name]['total_qty'] += (int) $cat->total_qty;
                $allCategories[$cat->name]['total_sales'] += (int) $cat->total_sales;
            } else {
                $allCategories[$cat->name] = [
                    'name' => $cat->name,
                    'color' => $cat->color,
                    'total_qty' => (int) $cat->total_qty,
                    'total_sales' => (int) $cat->total_sales,
                ];
            }
        }

        $topCategories = collect($allCategories)->sortByDesc('total_qty')->values()->map(fn($item) => (object)$item);

        // Top products today (combined)
        $productsTakeAway = TransactionItem::with('menu')
            ->whereHas('transaction', function ($q) use ($date) {
                $q->whereDate('created_at', $date);
            })
            ->select('menu_id', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_sales'))
            ->groupBy('menu_id')
            ->get();

        $productsDineIn = TableOrderItem::with('menu')
            ->whereHas('tableOrder', function ($q) use ($date) {
                $q->whereDate('created_at', $date);
            })
            ->select('menu_id', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_sales'))
            ->groupBy('menu_id')
            ->get();

        $allProductsArray = [];
        foreach ($productsTakeAway as $product) {
            $menuId = $product->menu_id;
            $allProductsArray[$menuId] = [
                'name' => $product->menu->name ?? 'Menu terhapus',
                'total_qty' => (int) $product->total_qty,
                'total_sales' => (int) $product->total_sales,
            ];
        }
        foreach ($productsDineIn as $product) {
            $menuId = $product->menu_id;
            if (isset($allProductsArray[$menuId])) {
                $allProductsArray[$menuId]['total_qty'] += (int) $product->total_qty;
                $allProductsArray[$menuId]['total_sales'] += (int) $product->total_sales;
            } else {
                $allProductsArray[$menuId] = [
                    'name' => $product->menu->name ?? 'Menu terhapus',
                    'total_qty' => (int) $product->total_qty,
                    'total_sales' => (int) $product->total_sales,
                ];
            }
        }

        $allSoldItems = collect($allProductsArray)->sortByDesc('total_qty')->values()->map(fn($item) => (object)$item);

        return view('reports.daily', compact(
            'date',
            'transactions',
            'dineInOrders',
            'totalPenjualan',
            'totalPenjualanTakeAway',
            'totalPenjualanDineIn',
            'totalModal',
            'totalPengeluaran',
            'labaKotor',
            'labaBersih',
            'expenses',
            'hourlySales',
            'topCategories',
            'allSoldItems'
        ));
    }

    public function monthly(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));
        $year = substr($month, 0, 4);
        $monthNum = substr($month, 5, 2);

        // Take away transactions (paginated)
        $transactions = Transaction::with(['items.menu', 'user'])
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $monthNum)
            ->orderBy('created_at', 'desc')
            ->paginate(25)
            ->withQueryString();

        // Dine-in orders (paginated)
        $dineInOrders = TableOrder::with(['items.menu', 'user', 'table'])
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $monthNum)
            ->orderBy('created_at', 'desc')
            ->paginate(25)
            ->withQueryString();

        // Calculate totals (separate queries for stats, not affected by pagination)
        $totalPenjualanTakeAway = Transaction::whereYear('created_at', $year)
            ->whereMonth('created_at', $monthNum)
            ->sum('total');
        $totalPenjualanDineIn = TableOrder::whereYear('created_at', $year)
            ->whereMonth('created_at', $monthNum)
            ->sum('total');
        $totalPenjualan = $totalPenjualanTakeAway + $totalPenjualanDineIn;

        $totalModalTakeAway = TransactionItem::whereHas('transaction', function ($q) use ($year, $monthNum) {
            $q->whereYear('created_at', $year)->whereMonth('created_at', $monthNum);
        })->sum(DB::raw('qty * cost_price'));

        $totalModalDineIn = TableOrderItem::whereHas('tableOrder', function ($q) use ($year, $monthNum) {
            $q->whereYear('created_at', $year)->whereMonth('created_at', $monthNum);
        })->sum(DB::raw('qty * cost_price'));

        $totalModal = $totalModalTakeAway + $totalModalDineIn;

        $totalPengeluaran = Expense::whereYear('date', $year)
            ->whereMonth('date', $monthNum)
            ->sum('amount');
        $labaKotor = $totalPenjualan - $totalModal;
        $labaBersih = $labaKotor - $totalPengeluaran;

        // Expenses (paginated)
        $expenses = Expense::whereYear('date', $year)
            ->whereMonth('date', $monthNum)
            ->orderBy('date', 'desc')
            ->paginate(25)
            ->withQueryString();

        // Daily breakdown for chart (both take away and dine-in)
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int)$monthNum, (int)$year);
        $dailySales = [];
        $dailyTransactions = [];
        $labels = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dateStr = sprintf('%s-%s-%02d', $year, $monthNum, $day);
            $labels[] = $day;

            $takeAwayDay = Transaction::whereDate('created_at', $dateStr)->sum('total');
            $dineInDay = TableOrder::whereDate('created_at', $dateStr)->sum('total');
            $dailySales[] = $takeAwayDay + $dineInDay;

            $takeAwayCount = Transaction::whereDate('created_at', $dateStr)->count();
            $dineInCount = TableOrder::whereDate('created_at', $dateStr)->count();
            $dailyTransactions[] = $takeAwayCount + $dineInCount;
        }

        // Top products this month (combined)
        $topProductsTakeAway = TransactionItem::with('menu')
            ->whereHas('transaction', function ($q) use ($year, $monthNum) {
                $q->whereYear('created_at', $year)->whereMonth('created_at', $monthNum);
            })
            ->select('menu_id', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_sales'))
            ->groupBy('menu_id')
            ->get();

        $topProductsDineIn = TableOrderItem::with('menu')
            ->whereHas('tableOrder', function ($q) use ($year, $monthNum) {
                $q->whereYear('created_at', $year)->whereMonth('created_at', $monthNum);
            })
            ->select('menu_id', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_sales'))
            ->groupBy('menu_id')
            ->get();

        // Merge and sort - combine both collections into array then back to collection
        $allProductsArray = [];

        foreach ($topProductsTakeAway as $product) {
            $menuId = $product->menu_id;
            $allProductsArray[$menuId] = [
                'menu_id' => $menuId,
                'menu' => $product->menu,
                'total_qty' => (int) $product->total_qty,
                'total_sales' => (int) $product->total_sales,
            ];
        }

        foreach ($topProductsDineIn as $product) {
            $menuId = $product->menu_id;
            if (isset($allProductsArray[$menuId])) {
                // Merge with existing data
                $allProductsArray[$menuId]['total_qty'] += (int) $product->total_qty;
                $allProductsArray[$menuId]['total_sales'] += (int) $product->total_sales;
            } else {
                $allProductsArray[$menuId] = [
                    'menu_id' => $menuId,
                    'menu' => $product->menu,
                    'total_qty' => (int) $product->total_qty,
                    'total_sales' => (int) $product->total_sales,
                ];
            }
        }

        // Convert to collection, sort, and take top 10
        $groupedProducts = collect($allProductsArray)
            ->sortByDesc('total_qty')
            ->take(10)
            ->map(function ($item) {
                return (object) $item;
            })
            ->values();

        return view('reports.monthly', compact(
            'month',
            'transactions',
            'dineInOrders',
            'totalPenjualan',
            'totalPenjualanTakeAway',
            'totalPenjualanDineIn',
            'totalModal',
            'totalPengeluaran',
            'labaKotor',
            'labaBersih',
            'expenses',
            'dailySales',
            'dailyTransactions',
            'labels',
            'groupedProducts'
        ));
    }

    public function profitLoss(Request $request)
    {
        $dateFrom = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->input('date_to', now()->toDateString());

        // Take away transactions
        $transactions = Transaction::with(['items.menu', 'user'])
            ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Dine-in orders
        $dineInOrders = TableOrder::with(['items.menu', 'user', 'table'])
            ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate totals
        $totalPenjualanTakeAway = $transactions->sum('total');
        $totalPenjualanDineIn = $dineInOrders->sum('total');
        $totalPenjualan = $totalPenjualanTakeAway + $totalPenjualanDineIn;

        $totalModalTakeAway = TransactionItem::whereHas('transaction', function ($q) use ($dateFrom, $dateTo) {
            $q->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59']);
        })->sum(DB::raw('qty * cost_price'));

        $totalModalDineIn = TableOrderItem::whereHas('tableOrder', function ($q) use ($dateFrom, $dateTo) {
            $q->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59']);
        })->sum(DB::raw('qty * cost_price'));

        $totalModal = $totalModalTakeAway + $totalModalDineIn;

        $totalPengeluaran = Expense::whereBetween('date', [$dateFrom, $dateTo])->sum('amount');
        $labaKotor = $totalPenjualan - $totalModal;
        $labaBersih = $labaKotor - $totalPengeluaran;
        $margin = $totalPenjualan > 0 ? round(($labaBersih / $totalPenjualan) * 100, 2) : 0;

        $expenses = Expense::whereBetween('date', [$dateFrom, $dateTo])
            ->orderBy('date', 'desc')
            ->get();

        // Expense breakdown by category
        $expenseByCategory = Expense::whereBetween('date', [$dateFrom, $dateTo])
            ->select('name', DB::raw('SUM(amount) as total'))
            ->groupBy('name')
            ->orderByDesc('total')
            ->get();

        // Daily profit trend (combined)
        $dates = [];
        $start = \Carbon\Carbon::parse($dateFrom);
        $end = \Carbon\Carbon::parse($dateTo);

        while ($start <= $end) {
            $dates[] = $start->toDateString();
            $start->addDay();
        }

        $profitLabels = [];
        $profitData = [];

        foreach ($dates as $date) {
            $takeAwaySales = Transaction::whereDate('created_at', $date)->sum('total');
            $dineInSales = TableOrder::whereDate('created_at', $date)->sum('total');

            $profitLabels[] = \Carbon\Carbon::parse($date)->format('d M');
            $profitData[] = $takeAwaySales + $dineInSales;
        }

        return view('reports.profit-loss', compact(
            'dateFrom',
            'dateTo',
            'transactions',
            'dineInOrders',
            'totalPenjualan',
            'totalPenjualanTakeAway',
            'totalPenjualanDineIn',
            'totalModal',
            'totalPengeluaran',
            'labaKotor',
            'labaBersih',
            'margin',
            'expenses',
            'expenseByCategory',
            'profitLabels',
            'profitData'
        ));
    }
}
