@extends('layouts.app')

@section('content')
    <div class="p-6 max-w-2xl mx-auto">

        <h1 class="text-2xl font-bold mb-6">✏️ Modifier Produit</h1>

        <form method="POST"
              action="{{ route('products.update', $product->id) }}"
              class="bg-white p-6 rounded-xl shadow space-y-4">

            @csrf
            @method('PUT')

            <input type="text" name="name"
                   value="{{ $product->name }}"
                   class="w-full border p-2 rounded">

            <textarea name="description"
                      class="w-full border p-2 rounded">{{ $product->description }}</textarea>

            <input type="number" name="price"
                   value="{{ $product->price }}"
                   class="w-full border p-2 rounded">

            <input type="number" name="stock_quantity"
                   value="{{ $product->stock_quantity }}"
                   class="w-full border p-2 rounded">

            <input type="number" name="alert_threshold"
                   value="{{ $product->alert_threshold }}"
                   class="w-full border p-2 rounded">

            <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg">
                Mettre à jour
            </button>

        </form>

    </div>
@endsection