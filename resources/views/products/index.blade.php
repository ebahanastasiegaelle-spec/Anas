@extends('layouts.app')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            📦 Gestion des Produits
        </h1>

        <a href="{{ route('products.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
            + Ajouter Produit
        </a>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABLE -->
    <div class="bg-white shadow rounded-xl overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Nom</th>
                    <th class="p-3 text-left">Prix</th>
                    <th class="p-3 text-left">Stock</th>
                    <th class="p-3 text-center">Actions</th>
                </tr>
            </thead>

            <tbody>

            @forelse($products as $product)

                <tr class="border-b hover:bg-gray-50">

                    <!-- NOM -->
                    <td class="p-3 font-semibold">
                        {{ $product->name }}
                    </td>

                    <!-- PRIX -->
                    <td class="p-3 text-green-600 font-medium">
                        {{ number_format($product->price) }} FCFA
                    </td>

                    <!-- STOCK -->
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-sm
                            {{ $product->stock_quantity <= $product->alert_threshold
                                ? 'bg-red-100 text-red-600'
                                : 'bg-green-100 text-green-600' }}">
                            {{ $product->stock_quantity }}
                        </span>
                    </td>

                    <!-- ACTIONS -->
                    <td class="p-3 space-y-3">

                        <div class="flex gap-2 justify-center">

                            <a href="{{ route('products.edit', $product->id) }}"
                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                Modifier
                            </a>

                            <form method="POST"
                                  action="{{ route('products.destroy', $product->id) }}">
                                @csrf
                                @method('DELETE')

                                <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                    Supprimer
                                </button>
                            </form>

                        </div>

                        <!-- ➕ STOCK IN -->
                        <form action="{{ route('stock.in', $product->id) }}"
                              method="POST"
                              class="flex justify-center gap-2 mt-2">

                            @csrf

                            <input type="number"
                                   name="quantity"
                                   min="1"
                                   placeholder="+"
                                   class="w-16 border rounded px-2 text-center text-sm">

                            <button class="bg-green-600 hover:bg-green-700 text-white px-2 py-1 rounded text-sm">
                                ➕
                            </button>
                        </form>

                        <!-- ➖ STOCK OUT -->
                        <form action="{{ route('stock.out', $product->id) }}"
                              method="POST"
                              class="flex justify-center gap-2">

                            @csrf

                            <input type="number"
                                   name="quantity"
                                   min="1"
                                   placeholder="-"
                                   class="w-16 border rounded px-2 text-center text-sm">

                            <button class="bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded text-sm">
                                ➖
                            </button>
                        </form>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="4" class="text-center p-6 text-gray-500">
                        Aucun produit disponible
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection