@extends('layouts.app')

@section('content')
    <div class="p-6 max-w-2xl mx-auto">

        <h1 class="text-2xl font-bold mb-6">➕ Ajouter un Produit</h1>

        <form method="POST" action="{{ route('products.store') }}"
              class="bg-white p-6 rounded-xl shadow space-y-4">

            @csrf

            <input type="text" name="name" placeholder="Nom du produit"
                   class="w-full border p-2 rounded">

            <textarea name="description" placeholder="Description"
                      class="w-full border p-2 rounded"></textarea>

            <input type="number" name="price" placeholder="Prix"
                   class="w-full border p-2 rounded">

            <input type="number" name="stock_quantity" placeholder="Quantité stock"
                   class="w-full border p-2 rounded">

            <input type="number" name="alert_threshold" placeholder="Seuil d’alerte"
                   class="w-full border p-2 rounded">

            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg">
                Enregistrer
            </button>

        </form>

    </div>
@endsection