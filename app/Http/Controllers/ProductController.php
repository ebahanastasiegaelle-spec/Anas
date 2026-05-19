<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * 📦 Liste des produits
     */
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->isAdmin()) {
            $products = Product::all();
        } else {
            $products = Product::where('user_id', $user->id)->get();
        }

        return view('products.index', compact('products'));
    }

    /**
     * ➕ Formulaire création
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * 💾 Enregistrer produit
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'alert_threshold' => 'nullable|integer|min:0',
        ]);

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock_quantity' => $request->stock_quantity,
            'alert_threshold' => $request->alert_threshold ?? 5,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Produit ajouté avec succès');
    }

    /**
     * ✏️ Edit
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        if (!Auth::user()->isAdmin() && $product->user_id !== Auth::id()) {
            abort(403, 'Accès refusé');
        }

        return view('products.edit', compact('product'));
    }

    /**
     * 🔄 Update
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if (!Auth::user()->isAdmin() && $product->user_id !== Auth::id()) {
            abort(403, 'Accès refusé');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock_quantity' => $request->stock_quantity,
            'alert_threshold' => $request->alert_threshold ?? 5,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Produit modifié avec succès');
    }

    /**
     * 🗑️ Delete
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if (!Auth::user()->isAdmin() && $product->user_id !== Auth::id()) {
            abort(403, 'Accès refusé');
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produit supprimé avec succès');
    }
}