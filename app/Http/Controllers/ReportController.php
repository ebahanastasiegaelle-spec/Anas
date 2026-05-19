<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 👑 admin voit tout
        if ($user->role === 'admin') {
            $products = Product::all();
        } else {
            // 👤 user voit seulement ses produits
            $products = Product::where('user_id', $user->id)->get();
        }

        $totalValue = $products->sum(function ($p) {
            return $p->price * $p->stock_quantity;
        });

        return view('report.index', compact('products', 'totalValue'));
    }
}