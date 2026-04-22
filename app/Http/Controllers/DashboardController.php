<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');
        $totalTransactions = Transaction::count();
        $totalUsers = User::count();

        $recentTransactions = Transaction::with(['product', 'user'])
            ->latest()
            ->take(5)
            ->get();

        $lowStockProducts = Product::where('stock', '<=', 10)
            ->orderBy('stock')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalStock',
            'totalTransactions',
            'totalUsers',
            'recentTransactions',
            'lowStockProducts'
        ));
    }
}
