<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        $menus = Menu::with('category')
            ->orderBy('name')
            ->get();

        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $printer = \App\Models\PrinterSetting::where('is_active', true)->first();

        return view('kasir.index', compact('menus', 'categories', 'printer'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:menus,id',
            'items.*.qty' => 'required|integer|min:1|max:999',
            'items.*.price' => 'required|integer|min:0',
            'items.*.cost_price' => 'required|integer|min:0',
            'total' => 'required|integer|min:0',
            'paid' => 'required|integer|min:0',
        ]);

        if ($validated['paid'] < $validated['total']) {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran kurang',
            ], 422);
        }

        // Verify total matches items
        $calculatedTotal = collect($validated['items'])->sum(function ($item) {
            return $item['qty'] * $item['price'];
        });

        if (abs($calculatedTotal - $validated['total']) > 1) {
            return response()->json([
                'success' => false,
                'message' => 'Total tidak sesuai dengan item',
            ], 422);
        }

        DB::beginTransaction();

        try {
            $transaction = Transaction::create([
                'invoice_code' => 'TRX-' . now()->format('YmdHis'),
                'total' => $validated['total'],
                'paid' => $validated['paid'],
                'change' => $validated['paid'] - $validated['total'],
                'user_id' => auth()->id(),
            ]);

            foreach ($validated['items'] as $item) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'menu_id' => $item['id'],
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'cost_price' => $item['cost_price'],
                    'subtotal' => $item['qty'] * $item['price'],
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'transaction_id' => $transaction->id,
                'invoice_code' => $transaction->invoice_code,
                'change' => $transaction->change,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Transaction error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada sistem. Silakan coba lagi.',
            ], 500);
        }
    }

    public function receipt($id)
    {
        $transaction = Transaction::with(['items.menu', 'user'])->findOrFail($id);
        $printer = \App\Models\PrinterSetting::where('is_active', true)->first();

        return view('kasir.receipt', compact('transaction', 'printer'));
    }

    public function testPrinter(\App\Models\PrinterSetting $printer)
    {
        return view('kasir.test-print', compact('printer'));
    }
}
