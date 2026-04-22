<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(): View
    {
        $transactions = Transaction::with(['product', 'user'])
            ->latest()
            ->paginate(10);

        return view('transactions.index', compact('transactions'));
    }

    public function create(): View
    {
        $products = Product::orderBy('name')->get();

        return view('transactions.create', compact('products'));
    }

    public function store(TransactionRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['user_id'] = auth()->id();

        $transaction = Transaction::create($validated);

        // Update stock berdasarkan tipe transaksi
        $product = Product::find($validated['product_id']);

        if ($validated['type'] === 'in') {
            $product->addStock($validated['quantity']);
        } else {
            $product->reduceStock($validated['quantity']);
        }

        $typeLabel = $validated['type'] === 'in' ? 'masuk' : 'keluar';

        return redirect()->route('transactions.index')
            ->with('success', "Transaksi barang {$typeLabel} berhasil dicatat.");
    }
}
