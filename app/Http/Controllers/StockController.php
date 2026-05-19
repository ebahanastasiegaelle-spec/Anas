<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class StockController extends Controller
{
    // ➕ Entrée stock
    public function stockIn(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($id);

        $product->stock_quantity += $request->quantity;
        $product->save();

        return back()->with('success', 'Stock ajouté avec succès');
    }

    // ➖ Sortie stock
    public function stockOut(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($id);

        if ($product->stock_quantity < $request->quantity) {
            return back()->with('error', 'Stock insuffisant');
        }

        $product->stock_quantity -= $request->quantity;
        $product->save();

        return back()->with('success', 'Stock retiré avec succès');
    }
}