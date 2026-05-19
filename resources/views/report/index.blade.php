@extends('layouts.app')

@section('content')

<div class="p-6">

    <h1 class="text-2xl font-bold mb-6">
        📊 Rapport d’inventaire
    </h1>

    <!-- 💰 TOTAL -->
    <div class="bg-white p-5 rounded shadow mb-6">
        <h2 class="text-xl font-semibold">
            💰 Valeur totale du stock :
            {{ number_format($totalValue) }} FCFA
        </h2>
    </div>

    <!-- TABLE -->
    <div class="bg-white shadow rounded overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Nom</th>
                    <th class="p-3 text-left">Prix</th>
                    <th class="p-3 text-left">Stock</th>
                    <th class="p-3 text-left">Valeur</th>
                </tr>
            </thead>

            <tbody>

            @foreach($products as $product)

                <tr class="border-b">

                    <td class="p-3">{{ $product->name }}</td>

                    <td class="p-3">{{ $product->price }}</td>

                    <td class="p-3">{{ $product->stock_quantity }}</td>

                    <td class="p-3 font-semibold text-green-600">
                        {{ $product->price * $product->stock_quantity }}
                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection