@extends('layouts.app')

@section('content')

<div class="p-6 space-y-6">

    <!-- 📊 TITRE -->
    <h1 class="text-3xl font-bold text-gray-800">
        📊 Dashboard Statistiques
    </h1>

    <!-- 📦 CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

        <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition">
            <p class="text-gray-500">Total Produits</p>
            <h2 class="text-2xl font-bold text-gray-800">
                {{ $totalProducts }}
            </h2>
        </div>

        <div class="bg-yellow-100 p-5 rounded-xl shadow hover:shadow-lg transition">
            <p class="text-gray-600">Stock Faible</p>
            <h2 class="text-2xl font-bold text-yellow-700">
                {{ $lowStockProducts }}
            </h2>
        </div>

        <div class="bg-red-100 p-5 rounded-xl shadow hover:shadow-lg transition">
            <p class="text-gray-600">Rupture Stock</p>
            <h2 class="text-2xl font-bold text-red-700">
                {{ $outOfStockProducts }}
            </h2>
        </div>

        <div class="bg-green-100 p-5 rounded-xl shadow hover:shadow-lg transition">
            <p class="text-gray-600">Valeur Stock</p>
            <h2 class="text-2xl font-bold text-green-700">
                {{ number_format($stockValue, 0, ',', ' ') }} FCFA
            </h2>
        </div>

    </div>

    <!-- ⚠️ ALERTES -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

        <!-- 🟡 STOCK FAIBLE -->
        <div class="bg-yellow-50 p-5 rounded-xl shadow">
            <h2 class="text-xl font-bold text-yellow-700 mb-3">
                ⚠️ Produits en Stock Faible
            </h2>

            @if($lowStockProductsList->count() > 0)
                <ul class="space-y-2">
                    @foreach($lowStockProductsList as $product)
                        <li class="flex justify-between bg-white p-2 rounded shadow-sm">
                            <span>{{ $product->name }}</span>
                            <span class="text-yellow-600 font-bold">
                                {{ $product->stock_quantity }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">Aucune alerte</p>
            @endif
        </div>

        <!-- 🔴 RUPTURE STOCK -->
        <div class="bg-red-50 p-5 rounded-xl shadow">
            <h2 class="text-xl font-bold text-red-700 mb-3">
                ❌ Produits en Rupture
            </h2>

            @if($outOfStockProductsList->count() > 0)
                <ul class="space-y-2">
                    @foreach($outOfStockProductsList as $product)
                        <li class="flex justify-between bg-white p-2 rounded shadow-sm">
                            <span>{{ $product->name }}</span>
                            <span class="text-red-600 font-bold">
                                0
                            </span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">Aucune rupture</p>
            @endif
        </div>

    </div>

</div>

@endsection