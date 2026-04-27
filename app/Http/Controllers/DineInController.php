<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Table;
use App\Models\Menu;
use App\Models\TableOrder;
use App\Models\TableOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DineInController extends Controller
{
    /**
     * Show table selection landing page
     */
    public function index()
    {
        $tables = Table::orderBy('nomor_meja')->get();

        return view('kasir.dine-in.index', compact('tables'));
    }

    /**
     * Show order page for specific table
     */
    public function show(Table $table)
    {
        $menus = Menu::with('category')
            ->orderBy('name')
            ->get();

        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        // Get or create active order for this table
        $activeOrder = $table->activeOrder;

        $cartItems = [];
        if ($activeOrder) {
            $items = $activeOrder->items()->with('menu')->get();
            foreach ($items as $item) {
                $cartItems[] = [
                    'id' => $item->menu_id,
                    'name' => $item->menu->name,
                    'price' => $item->price,
                    'qty' => $item->qty,
                    'subtotal' => $item->subtotal,
                    'status' => $item->status,
                    'item_id' => $item->id,
                ];
            }
        }

        $printer = \App\Models\PrinterSetting::where('is_active', true)->first();

        return view('kasir.dine-in.order', compact('table', 'menus', 'activeOrder', 'cartItems', 'categories', 'printer'));
    }

    /**
     * Create or add items to table order
     */
    public function store(Request $request, Table $table)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:menus,id',
            'items.*.qty' => 'required|integer|min:1|max:999',
            'items.*.price' => 'required|integer|min:0',
            'items.*.cost_price' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();

        try {
            // Get or create active order
            $order = $table->activeOrder;

            if (!$order) {
                $order = TableOrder::create([
                    'table_id' => $table->id,
                    'status' => 'active',
                    'total' => 0,
                    'paid' => 0,
                    'change' => 0,
                    'user_id' => auth()->id(),
                ]);

                // Update table status
                $table->update(['status' => 'occupied']);
            }

            // Add items to order
            foreach ($validated['items'] as $itemData) {
                $subtotal = $itemData['qty'] * $itemData['price'];

                TableOrderItem::create([
                    'table_order_id' => $order->id,
                    'menu_id' => $itemData['id'],
                    'qty' => $itemData['qty'],
                    'price' => $itemData['price'],
                    'cost_price' => $itemData['cost_price'],
                    'subtotal' => $subtotal,
                    'status' => 'pending',
                ]);

                // Update order total
                $order->increment('total', $subtotal);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'message' => 'Order berhasil ditambahkan',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Dine-in order error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada sistem. Silakan coba lagi.',
            ], 500);
        }
    }

    /**
     * Update item status (pending -> served)
     */
    public function markServed(TableOrderItem $item)
    {
        $item->update(['status' => 'served']);

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil disajikan',
        ]);
    }

    /**
     * Show payment page for table
     */
    public function payment(Table $table)
    {
        $order = $table->activeOrder;

        if (!$order) {
            return redirect()->route('kasir.dine-in.index')
                ->with('error', 'Tidak ada order aktif untuk meja ini');
        }

        $items = $order->items()->with('menu')->get();

        return view('kasir.dine-in.payment', compact('table', 'order', 'items'));
    }

    /**
     * Process payment for table order
     */
    public function processPayment(Request $request, Table $table)
    {
        $order = $table->activeOrder;

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada order aktif untuk meja ini',
            ], 404);
        }

        $validated = $request->validate([
            'paid' => 'required|integer|min:0',
        ]);

        if ($validated['paid'] < $order->total) {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran kurang',
            ], 422);
        }

        DB::beginTransaction();

        try {
            $change = $validated['paid'] - $order->total;

            $order->update([
                'paid' => $validated['paid'],
                'change' => $change,
                'status' => 'paid',
            ]);

            // Update table status back to available
            $table->update(['status' => 'available']);

            DB::commit();

            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'change' => $change,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Dine-in payment error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada sistem. Silakan coba lagi.',
            ], 500);
        }
    }

    /**
     * Show receipt for paid order
     */
    public function receipt(TableOrder $order)
    {
        if ($order->status !== 'paid') {
            return redirect()->back()->with('error', 'Order belum dibayar');
        }

        $items = $order->items()->with('menu')->get();
        $table = $order->table;
        $printer = \App\Models\PrinterSetting::where('is_active', true)->first();

        return view('kasir.dine-in.receipt', compact('order', 'items', 'table', 'printer'));
    }

    /**
     * Remove item from order (qty = 1 deletes, otherwise decrements)
     */
    public function removeItem(TableOrderItem $item)
    {
        DB::beginTransaction();

        try {
            $order = $item->tableOrder;
            $itemTotal = $item->subtotal;

            $item->delete();

            // Update order total
            $order->decrement('total', $itemTotal);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Item berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Remove item error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada sistem',
            ], 500);
        }
    }
}
