<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // 👑 ADMIN → tout voir
        if ($user->isAdmin()) {

            $productsQuery = Product::query();

        } else {

            $productsQuery = Product::where('user_id', $user->id);
        }

        // 📊 STATS
        $totalProducts = $productsQuery->count();

        $lowStockProducts = (clone $productsQuery)
            ->whereColumn('stock_quantity', '<=', 'alert_threshold')
            ->count();

        $outOfStockProducts = (clone $productsQuery)
            ->where('stock_quantity', '<=', 0)
            ->count();

        $stockValue = (clone $productsQuery)
            ->sum(DB::raw('stock_quantity * price'));

        // ⚠️ LISTES
        $lowStockProductsList = (clone $productsQuery)
            ->whereColumn('stock_quantity', '<=', 'alert_threshold')
            ->where('stock_quantity', '>', 0)
            ->orderBy('stock_quantity', 'asc')
            ->get();

        $outOfStockProductsList = (clone $productsQuery)
            ->where('stock_quantity', '<=', 0)
            ->orderBy('name', 'asc')
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'lowStockProducts',
            'outOfStockProducts',
            'stockValue',
            'lowStockProductsList',
            'outOfStockProductsList'
        ));
    }
}