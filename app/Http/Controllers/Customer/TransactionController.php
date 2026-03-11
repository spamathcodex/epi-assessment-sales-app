<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::where('user_id', Auth::id())
            ->orderBy('date', 'desc');

        // Optional filtering
        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        $transactions = $query->paginate(10);

        return view('customer.transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        // Ensure customer can only view their own transactions
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $transaction->load('items.product');

        return view('customer.transactions.show', compact('transaction'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('customer.transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'quantities' => 'required|array',
            'quantities.*' => 'integer|min:0',
        ]);

        // Filter products with quantity > 0
        $items = collect($request->quantities)
            ->filter(fn($qty) => $qty > 0)
            ->map(fn($qty, $productId) => [
                'product_id' => $productId,
                'quantity' => $qty,
            ]);

        if ($items->isEmpty()) {
            return back()->with('error', 'Minimal satu produk harus dibeli.');
        }

        DB::transaction(function () use ($items) {
            // Create transaction
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'date' => now(),
                'total_amount' => 0,
            ]);

            $totalAmount = 0;

            // Create transaction items
            foreach ($items as $item) {
                $product = Product::find($item['product_id']);
                $subtotal = $product->price * $item['quantity'];

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price_at_time' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                $totalAmount += $subtotal;
            }

            // Update total amount
            $transaction->update(['total_amount' => $totalAmount]);
        });

        return redirect()->route('customer.transactions.index')
            ->with('success', 'Transaksi berhasil dibuat.');
    }
}
